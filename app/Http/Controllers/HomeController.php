<?php

namespace App\Http\Controllers;

use App\Enums\LendingStatus;
use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Dashboard user: ringkasan peminjaman dan barang yang harus segera dikembalikan.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        // Status yang berarti barang sedang / akan berada di tangan user.
        $active = [LendingStatus::Approved->value, LendingStatus::ReturnRequested->value];

        $stats = [
            'totalItems' => (int) Item::sum('available'),
            'current' => Lending::where('user_id', $userId)
                ->whereIn('status', $active)
                ->where('borrow_at', '<=', now())
                ->count(),
            'upcoming' => Lending::where('user_id', $userId)
                ->where('status', LendingStatus::Approved->value)
                ->where('borrow_at', '>', now())
                ->count(),
            'pending' => Lending::where('user_id', $userId)
                ->where('status', LendingStatus::Pending->value)
                ->count(),
        ];

        $upcomingReturns = Lending::with('item')
            ->where('user_id', $userId)
            ->whereIn('status', $active)
            ->where('borrow_at', '<=', now())
            ->orderBy('return_at')
            ->limit(3)
            ->get();

        return view('home', [
            'title' => 'ImmaLend - Home',
            'stats' => $stats,
            'upcomingReturns' => $upcomingReturns,
        ]);
    }
}
