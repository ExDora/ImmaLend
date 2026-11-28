<?php

namespace App\Http\Controllers;

use App\Models\ItemRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItemRequestController extends Controller
{
    /**
     * Halaman admin: daftar permintaan barang baru dari user.
     *
     * Status request:
     *   pending : baru masuk, belum dibaca admin (dihitung di badge sidebar)
     *   read    : sudah dibaca admin
     *   added   : sudah ditanggapi dengan menambah barang ke inventory
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $requests = ItemRequest::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_name', 'like', "%{$search}%")
                        ->orWhere('requester_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.items.requests', [
            'title' => 'ImmaLend - Item Requests',
            'requests' => $requests,
            'pendingCount' => ItemRequest::where('status', 'pending')->count(),
        ]);
    }

    /**
     * Tandai satu request sebagai sudah dibaca.
     */
    public function markRead(ItemRequest $itemRequest): RedirectResponse
    {
        if ($itemRequest->status === 'pending') {
            $itemRequest->update(['status' => 'read']);
        }

        return back()->with('success', 'Request marked as read.');
    }

    /**
     * Tandai semua request yang belum dibaca sebagai sudah dibaca.
     */
    public function markAllRead(): RedirectResponse
    {
        $count = ItemRequest::where('status', 'pending')->update(['status' => 'read']);

        return back()->with(
            'success',
            $count > 0 ? "{$count} request(s) marked as read." : 'There are no unread requests.'
        );
    }
}
