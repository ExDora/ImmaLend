<?php

namespace App\Http\Controllers\LendingAction;

use App\Enums\LendingStatus;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApproveLendingController extends Controller
{
    /**
     * Pending -> Approved, lalu kurangi stok.
     *
     * Semua pengecekan dilakukan di dalam transaksi dengan lockForUpdate()
     * supaya dua admin yang menyetujui bersamaan tidak membuat stok minus.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lending_id' => ['required', 'integer', 'exists:lendings,id'],
        ]);

        $error = DB::transaction(function () use ($validated, $request) {
            $lending = Lending::lockForUpdate()->findOrFail($validated['lending_id']);

            // Hanya permintaan yang masih pending yang boleh disetujui.
            if ($lending->status !== LendingStatus::Pending) {
                return 'Only pending requests can be approved.';
            }

            $item = Item::lockForUpdate()->findOrFail($lending->item_id);

            // Stok bisa berkurang sejak user mengajukan, jadi cek lagi.
            if ($lending->amount > $item->available) {
                return "Not enough stock: only {$item->available} unit(s) of {$item->name} available.";
            }

            $item->decrement('available', $lending->amount);

            $lending->update([
                'status' => LendingStatus::Approved,
                'processed_by' => $request->user()->id,
            ]);

            return null;
        });

        return redirect()
            ->route('lendings.admin-index')
            ->with($error ? 'error' : 'success', $error ?? 'Borrowing request has been approved.');
    }
}
