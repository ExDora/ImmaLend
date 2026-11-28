<?php

namespace App\Http\Controllers\LendingAction;

use App\Enums\LendingStatus;
use App\Http\Controllers\Controller;
use App\Models\Lending;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RequestReturnController extends Controller
{
    /**
     * User menekan "Return Item": Approved -> ReturnRequested.
     * Barang baru benar-benar dianggap kembali setelah admin menekan Confirm Return.
     */
    public function __invoke(Request $request, Lending $lending): RedirectResponse
    {
        // User hanya boleh mengembalikan peminjamannya sendiri.
        abort_unless($lending->user_id === $request->user()->id, 403);

        // Harus sudah disetujui dan sudah masuk masa pinjam.
        if ($lending->status !== LendingStatus::Approved || $lending->borrow_at->isFuture()) {
            return redirect()
                ->route('lendings.index')
                ->with('error', 'This item cannot be returned right now.');
        }

        $lending->update([
            'status' => LendingStatus::ReturnRequested,
            'return_requested_at' => now(),
        ]);

        return redirect()
            ->route('lendings.index')
            ->with('success', 'Return request sent. Please hand the item to the admin for confirmation.');
    }
}
