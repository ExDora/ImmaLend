<?php

namespace App\Http\Controllers\LendingAction;

use App\Enums\LendingStatus;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CancelLendingController extends Controller
{
    /**
     * User membatalkan peminjamannya sendiri.
     *
     * Boleh dibatalkan selama masih Pending, atau sudah Approved tetapi belum
     * masuk tanggal pinjam (Upcoming). Kalau sudah Approved, stok dikembalikan.
     */
    public function __invoke(Request $request, Lending $lending): RedirectResponse
    {
        abort_unless($lending->user_id === $request->user()->id, 403);

        $cancelled = DB::transaction(function () use ($lending) {
            // Ambil ulang dengan kunci supaya status yang dibaca pasti terbaru.
            $lending = Lending::lockForUpdate()->findOrFail($lending->id);

            $isPending = $lending->status === LendingStatus::Pending;
            $isUpcoming = $lending->status === LendingStatus::Approved && $lending->borrow_at->isFuture();

            if (!$isPending && !$isUpcoming) {
                return false;
            }

            if ($isUpcoming) {
                $item = Item::lockForUpdate()->findOrFail($lending->item_id);

                $item->update([
                    'available' => min($item->quantity, $item->available + $lending->amount),
                ]);
            }

            $lending->update(['status' => LendingStatus::Cancelled]);

            return true;
        });

        return back()->with(
            $cancelled ? 'success' : 'error',
            $cancelled ? 'Your borrowing has been cancelled.' : 'This borrowing can no longer be cancelled.'
        );
    }
}
