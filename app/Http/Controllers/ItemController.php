<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    /**
     * Daftar barang untuk user (List of Items).
     */
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->filled('category'), fn($query) => $query->whereHas(
                'category',
                fn($category) => $category->where('name', $request->query('category'))
            ))
            ->when($request->filled('search'), fn($query) => $query->where(
                'name',
                'like',
                '%' . $request->query('search') . '%'
            ))
            ->orderBy('category_id')
            ->orderBy('code')
            ->paginate(8)
            ->withQueryString();

        return view('public.items.index', [
            'title' => 'ImmaLend - Item List',
            'items' => $items,
        ]);
    }

    /**
     * Halaman Inventory (admin): daftar barang dengan filter kategori,
     * status stok, dan pencarian.
     */
    public function inventory(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $items = Item::with('category')
            ->when($request->filled('category'), fn($query) => $query->whereHas(
                'category',
                fn($category) => $category->where('name', $request->query('category'))
            ))
            ->when($status === 'available', fn($query) => $query->where('available', '>', 0))
            ->when($status === 'out', fn($query) => $query->where('available', 0))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('category_id')
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin.items.inventory', [
            'title' => 'ImmaLend - Inventory',
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Form tambah barang (admin).
     *
     * Kalau dibuka dari halaman Item Requests (?request=ID), nama dan kategori
     * langsung terisi dari permintaan user tersebut.
     */
    public function create(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $itemRequest = $request->filled('request')
            ? ItemRequest::find($request->query('request'))
            : null;

        $prefill = $itemRequest ? [
            'name' => $itemRequest->item_name,
            'category_id' => $this->matchCategoryId($itemRequest->category, $categories),
        ] : [];

        return view('admin.items.create', [
            'title' => 'ImmaLend - Add New Item',
            'categories' => $categories,
            'itemRequest' => $itemRequest,
            'prefill' => $prefill,
        ]);
    }

    /**
     * Simpan barang baru (admin).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', 'unique:items,code'],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'item_request_id' => ['nullable', 'integer', 'exists:item_requests,id'],
        ]);

        $image = $request->hasFile('image')
            ? $this->storeImage($request->file('image'), $validated['name'])
            : null;

        Item::create([
            'category_id' => $validated['category_id'],
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'image' => $image,
            'location' => 'Storage Room',   // form belum punya kolom lokasi, pakai nilai awal
            'condition' => 'good',
            'quantity' => $validated['quantity'],
            'available' => $validated['quantity'],   // barang baru: semua tersedia
        ]);

        // Barang ditambahkan untuk menanggapi request user -> tandai request sudah ditanggapi.
        if (!empty($validated['item_request_id'])) {
            ItemRequest::whereKey($validated['item_request_id'])->update(['status' => 'added']);
        }

        return redirect()
            ->route('inventory')
            ->with('success', 'Item has been added.');
    }

    /**
     * Display the specified resource (halaman detail barang untuk user).
     */
    public function show(string $id)
    {
        $item = Item::with('category')->findOrFail($id);

        return view('items.show', [
            'title' => 'ImmaLend - Show Item',
            'item' => $item,
        ]);
    }

    /**
     * Form ubah barang (admin).
     */
    public function edit(string $id)
    {
        return view('admin.items.edit', [
            'title' => 'ImmaLend - Edit Item',
            'item' => Item::findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Simpan perubahan barang (admin).
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $item = Item::findOrFail($id);

        // Jumlah unit yang sedang dipinjam. Total tidak boleh lebih kecil dari ini.
        $borrowed = $item->quantity - $item->available;
        $minQuantity = max(1, $borrowed);

        $messages = [];
        if ($borrowed > 0) {
            $messages['quantity.min'] = "Quantity cannot be lower than the {$borrowed} unit(s) currently borrowed.";
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', Rule::unique('items', 'code')->ignore($item->id)],
            'category_id' => ['required', 'exists:categories,id'],
            'quantity' => ['required', 'integer', "min:{$minQuantity}", 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], $messages);

        $image = $item->image;

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $image = $this->storeImage($request->file('image'), $validated['name']);
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'image' => $image,
            'quantity' => $validated['quantity'],
            // Stok tersedia = total baru dikurangi yang sedang dipinjam.
            'available' => $validated['quantity'] - $borrowed,
        ]);

        return redirect()
            ->route('inventory')
            ->with('success', 'Item has been updated.');
    }

    /**
     * Hapus barang (admin). Barang yang pernah dipinjam tidak boleh dihapus
     * supaya riwayat peminjaman tetap utuh.
     */
    public function destroy(string $id): RedirectResponse
    {
        $item = Item::findOrFail($id);

        if ($item->lendings()->exists()) {
            return redirect()
                ->route('inventory')
                ->with('error', "{$item->name} has borrowing records and cannot be deleted.");
        }

        $image = $item->image;

        $item->delete();
        $this->deleteImage($image);

        return redirect()
            ->route('inventory')
            ->with('success', 'Item has been deleted.');
    }

    /**
     * Display the request item form.
     */
    public function requestItemForm()
    {
        $title = "ImmaLend - Request Item";

        return view('public.items.request', [
            'title' => $title
        ]);
    }

    /**
     * Validate and receive the request item form.
     */
    public function submitRequest(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'class' => ['required', 'string', 'max:50'],
            'item_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'reason' => ['required', 'string', 'max:500'],
            'terms' => ['accepted'],
        ], [
            'terms.accepted' => 'You must confirm that you have read the Request Conditions.',
        ]);

        ItemRequest::create([
            'user_id' => $request->user()->id,
            'requester_name' => $validated['name'],
            'class_name' => $validated['class'],
            'item_name' => $validated['item_name'],
            'category' => $validated['category'],
            'reason' => $validated['reason'],
        ]);

        return redirect()
            ->route('items.request')
            ->with('success', 'Your request has been submitted successfully.');
    }

    /**
     * Cocokkan teks kategori dari request user dengan kategori di database.
     * "Facilities" di tampilan = kategori "Room" di database.
     */
    private function matchCategoryId(string $text, $categories): ?int
    {
        $key = strtolower(trim($text));

        if (in_array($key, ['facilities', 'facility', 'room'], true)) {
            $key = 'room';
        }

        return $categories->first(fn($category) => strtolower($category->name) === $key)?->id;
    }

    /**
     * Simpan gambar upload ke public/images/items dan kembalikan path relatifnya.
     * Nama file diawali "upload-" agar bisa dibedakan dari gambar bawaan project.
     */
    private function storeImage(UploadedFile $file, string $name): string
    {
        $filename = 'upload-' . time() . '-' . (Str::slug($name) ?: 'item') . '.' . $file->extension();

        $file->move(public_path('images/items'), $filename);

        return 'images/items/' . $filename;
    }

    /**
     * Hapus gambar hanya kalau itu hasil upload. Gambar bawaan project tidak disentuh.
     */
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with(basename($path), 'upload-')) {
            File::delete(public_path($path));
        }
    }
}
