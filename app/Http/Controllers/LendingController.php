<?php

namespace App\Http\Controllers;


use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use App\Models\Lending;
use App\Enums\LendingStatus;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LendingController extends Controller
{
    /**
     * Daftar peminjaman milik user yang login (tab: current, upcoming, pending).
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $tab = $request->query('tab', 'current');

        $counts = [
            'current' => $this->tabQuery($userId, 'current')->count(),
            'upcoming' => $this->tabQuery($userId, 'upcoming')->count(),
            'pending' => $this->tabQuery($userId, 'pending')->count(),
        ];

        $lendings = $this->tabQuery($userId, $tab)
            ->with('item.category')
            ->latest('borrow_at')
            ->get();

        return view('public.lendings.index', [
            'title' => 'ImmaLend - My Borrowings',
            'lendings' => $lendings,
            'counts' => $counts,
            'activeTab' => $tab,
        ]);
    }

    /**
     * Query peminjaman user untuk satu tab.
     * - upcoming: sudah disetujui, tanggal pinjam belum tiba
     * - pending : menunggu persetujuan admin
     * - current : sudah disetujui dan tanggal pinjam sudah tiba
     */
    private function tabQuery(int $userId, string $tab)
    {
        $query = Lending::where('user_id', $userId);

        return match ($tab) {
            'upcoming' => $query->where('status', LendingStatus::Approved)
                ->where('borrow_at', '>', now()),
            'pending' => $query->where('status', LendingStatus::Pending),
            default => $query->whereIn('status', [LendingStatus::Approved, LendingStatus::ReturnRequested])
                ->where('borrow_at', '<=', now()),
        };
    }

    public function adminIndex(Request $request)
    {
        // Tab: pending (default), approved, rejected
        $tab = $request->query('status', 'pending');

        if (!in_array($tab, ['pending', 'approved', 'rejected'], true)) {
            $tab = 'pending';
        }

        $statuses = match ($tab) {
            'approved' => [
                LendingStatus::Approved->value,
                LendingStatus::ReturnRequested->value,
                LendingStatus::Returned->value,
            ],
            'rejected' => [LendingStatus::Rejected->value],
            default => [LendingStatus::Pending->value],
        };

        $search = trim((string) $request->query('search', ''));
        $date = $this->parseDate($request->query('date'));

        $lendings = Lending::with(['user' => fn($query) => $query->withTrashed(), 'item'])
            ->whereIn('status', $statuses)
            ->when($request->filled('category'), fn($query) => $query->whereHas(
                'item.category',
                fn($category) => $category->where('name', $request->query('category'))
            ))
            ->when($date, fn($query) => $query->whereDate('borrow_at', $date->toDateString()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn($i) => $i
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.lendings.admin-index', [
            'title' => 'Borrowing Requests',
            'lendings' => $lendings,
            'tab' => $tab,
            'pendingCount' => Lending::where('status', LendingStatus::Pending->value)->count(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Form peminjaman. Wajib membawa ?item=ID dari halaman List of Items.
     */
    public function create(Request $request)
    {
        $item = Item::with('category')->find($request->query('item'));

        if (!$item) {
            return redirect()->route('items.index')
                ->with('error', 'Please choose an item first.');
        }

        if ($item->available < 1) {
            return redirect()->route('items.index')
                ->with('error', "{$item->name} is not available right now.");
        }

        return view('public.lendings.create', [
            'title' => 'ImmaLend - Borrow Item',
            'item' => $item,
            'timeSlots' => $this->timeSlots(),
        ]);
    }

    /**
     * Simpan pengajuan peminjaman dengan status pending.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
            'borrow_time' => ['required', Rule::in($this->timeSlots())],
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'return_time' => ['required', Rule::in($this->timeSlots())],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $borrowAt = Carbon::parse($validated['borrow_date'])->setTimeFromTimeString($validated['borrow_time']);
        $returnAt = Carbon::parse($validated['return_date'])->setTimeFromTimeString($validated['return_time']);

        if ($borrowAt->lt(now())) {
            throw ValidationException::withMessages([
                'borrow_time' => 'The borrowing time cannot be in the past.',
            ]);
        }

        if ($returnAt->lte($borrowAt)) {
            throw ValidationException::withMessages([
                'return_time' => 'The return time must be after the borrowing time.',
            ]);
        }

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['amount'] > $item->available) {
            throw ValidationException::withMessages([
                'amount' => "Only {$item->available} unit(s) of {$item->name} available.",
            ]);
        }

        $lending = Lending::create([
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
            'amount' => $validated['amount'],
            'borrow_at' => $borrowAt,
            'return_at' => $returnAt,
            'reason' => $validated['reason'],
            'status' => LendingStatus::Pending,
        ]);

        return redirect()->route('lendings.show', $lending->id);
    }

    /**
     * Halaman Request Success.
     */
    public function show(Request $request, string $id)
    {
        $lending = Lending::with(['item', 'user.profile.schoolClass'])->findOrFail($id);

        // User biasa hanya boleh melihat peminjamannya sendiri.
        abort_unless(
            $request->user()->isAdmin() || $lending->user_id === $request->user()->id,
            403
        );

        return view('public.lendings.show', [
            'title' => 'ImmaLend - Request Success',
            'lending' => (object) [
                'name' => $lending->user->name,
                'class' => $lending->user->profile?->schoolClass?->name ?? '-',
                'item_name' => $lending->item->name,
                'amount' => $lending->amount,
                'loan_date' => $lending->borrow_at->format('d F Y, H:i'),
                'return_date' => $lending->return_at->format('d F Y, H:i'),
                'claim_deadline' => $lending->borrow_at->format('d F Y'),
            ],
        ]);
    }

    /**
     * Halaman admin: daftar barang yang sudah diminta kembali oleh user
     * dan menunggu konfirmasi admin (status return_requested).
     */
    public function returnConfirmation(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $date = $this->parseDate($request->query('date'));

        $lendings = Lending::with(['user' => fn($query) => $query->withTrashed(), 'item.category'])
            ->where('status', LendingStatus::ReturnRequested->value)
            ->when($request->filled('category'), fn($query) => $query->whereHas(
                'item.category',
                fn($category) => $category->where('name', $request->query('category'))
            ))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn($i) => $i
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->when($date, fn($query) => $query->whereDate('return_requested_at', $date->toDateString()))
            ->orderBy('return_requested_at')
            ->paginate(8)
            ->withQueryString();

        return view('admin.lendings.return-confirmation', [
            'title' => 'ImmaLend - Return Confirmation',
            'lendings' => $lendings,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Riwayat peminjaman semua user (admin).
     */
    public function lendingHistory(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $lendings = Lending::with(['user' => fn($query) => $query->withTrashed(), 'item.category'])
            ->history()
            ->borrowedWithin($request->query('date'))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('item', fn($i) => $i
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%"));
                });
            })
            ->latest('borrow_at')
            ->paginate(10)
            ->withQueryString();

        // Peminjaman yang benar-benar terjadi (sudah disetujui).
        $realStatuses = [
            LendingStatus::Approved->value,
            LendingStatus::ReturnRequested->value,
            LendingStatus::Returned->value,
        ];

        return view('admin.lendings.lending-history', [
            'title' => 'ImmaLend - Lending History',
            'lendings' => $lendings,
            'totalBorrowers' => Lending::whereIn('status', $realStatuses)->distinct()->count('user_id'),
            'totalTransactions' => Lending::whereIn('status', $realStatuses)->count(),
        ]);
    }

    /**
     * Riwayat peminjaman milik user yang login.
     */
    public function userLendingHistory(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $lendings = Lending::with('item.category')
            ->where('user_id', $request->user()->id)
            ->history()
            ->statusFilter($request->query('status'))
            ->borrowedWithin($request->query('date'))
            ->when($search !== '', fn($query) => $query->whereHas('item', fn($i) => $i
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")))
            ->latest('borrow_at')
            ->paginate(10)
            ->withQueryString();

        return view('public.lendings.lending-history', [
            'title' => 'ImmaLend - Borrowing History',
            'lendings' => $lendings,
        ]);
    }

    /**
     * Pilihan jam di form peminjaman: 07:00 sampai 17:00, setiap 30 menit.
     *
     * @return list<string>
     */
    private function timeSlots(): array
    {
        $slots = [];

        for ($minutes = 7 * 60; $minutes <= 17 * 60; $minutes += 30) {
            $slots[] = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
        }

        return $slots;
    }

    /**
     * Ubah teks tanggal dari filter menjadi Carbon. Kembalikan null kalau tidak valid.
     */
    private function parseDate(?string $value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
