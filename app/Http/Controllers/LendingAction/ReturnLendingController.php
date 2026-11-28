<?php

namespace App\Http\Controllers\LendingAction;

use App\Enums\LendingStatus;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnLendingController extends Controller
{
    /**
     * Admin menekan "Confirm Return": ReturnRequested -> Returned, stok kembali.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lending_id' => ['required', 'integer', 'exists:lendings,id'],
        ]);

        $error = DB::transaction(function () use ($validated) {
            $lending = Lending::lockForUpdate()->findOrFail($validated['lending_id']);

            if ($lending->status !== LendingStatus::ReturnRequested) {
                return 'Only items waiting for return confirmation can be confirmed.';
            }

            $item = Item::lockForUpdate()->findOrFail($lending->item_id);

            // Stok tidak boleh melebihi jumlah total barang.
            $item->update([
                'available' => min($item->quantity, $item->available + $lending->amount),
            ]);

            $lending->update([
                'status' => LendingStatus::Returned,
                'returned_at' => now(),
            ]);

            return null;
        });

        return redirect()
            ->route('admin.return-confirmation')
            ->with($error ? 'error' : 'success', $error ?? 'Return has been confirmed.');
    }
}
