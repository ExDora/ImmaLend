@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="flex min-h-screen">

        <!-- Sidebar -->

        <!-- Main -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->

            <!-- Content -->
            <main class="flex-1 px-10 py-10 bg-white">
                <h1 class="text-3xl font-bold text-blue-950">Lending History</h1>
                <p class="text-blue-950/70 mt-1 mb-8">Manage and monitor all school item lending activities.</p>

                <!-- Stat cards -->
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div class="border border-gray-300 rounded-2xl px-7 py-6 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m5-1.13a4 4 0 100-8 4 4 0 000 8zm6 8v-2a4 4 0 00-3-3.87" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-blue-950 font-medium">Total Borrowers</p>
                            <p class="text-3xl font-bold text-blue-950 leading-tight">{{ $totalBorrowers }}</p>
                            <p class="text-sm text-blue-950/60">students and teachers who borrowed</p>
                        </div>
                    </div>
                    <div class="border border-gray-300 rounded-2xl px-7 py-6 flex items-center gap-5">
                        <div class="w-14 h-14 rounded-full bg-purple-100 flex items-center justify-center shrink-0">
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6M9 8h1M5 4h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-blue-950 font-medium">Total Lending Transactions</p>
                            <p class="text-3xl font-bold text-blue-950 leading-tight">{{ $totalTransactions }}</p>
                            <p class="text-sm text-blue-950/60">Total number of lending transactions</p>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <form method="GET" action="{{ route('lendings.adminhistory') }}"
                    class="flex flex-wrap items-center gap-4 mb-6">
                    <div class="relative w-80">
                        <input type="text" name="date" value="{{ request('date') }}" placeholder="Select date range"
                            data-datepicker data-mode="range" data-autosubmit
                            class="w-full rounded-xl border border-gray-300 pl-4 pr-11 py-3 text-blue-950/60 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
                        <svg class="w-5 h-5 text-blue-950/50 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M8 2v4M16 2v4" />
                        </svg>
                    </div>
                    <div class="relative flex-1 min-w-[220px] ml-auto">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search borrower or item"
                            class="w-full rounded-xl border border-gray-300 pl-4 pr-11 py-3 text-blue-950 placeholder-blue-950/40 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
                        <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2" aria-label="Search">
                            <svg class="w-5 h-5 text-blue-950/50" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="M21 21l-4.35-4.35" />
                            </svg>
                        </button>
                    </div>

                    @if (request()->hasAny(['date', 'search']))
                        <a href="{{ route('lendings.adminhistory') }}"
                            class="text-sm font-semibold text-blue-950/70 hover:text-blue-950 underline">Reset</a>
                    @endif
                </form>

                <!-- Table -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-blue-950">
                            <tr>
                                <th class="px-6 py-4 font-semibold">No.</th>
                                <th class="px-6 py-4 font-semibold">Borrower</th>
                                <th class="px-6 py-4 font-semibold">Items</th>
                                <th class="px-6 py-4 font-semibold">Loan Date</th>
                                <th class="px-6 py-4 font-semibold">Return Date</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($lendings as $lending)
                                @php
                                    $status = $lending->displayStatus();
                                    $badge = match ($status) {
                                        'Completed' => 'bg-green-100 text-green-700',
                                        'Overdue' => 'bg-amber-100 text-amber-700',
                                        'Cancelled', 'Rejected' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp
                                <tr>
                                    <td class="px-6 py-4 text-blue-950 align-top">{{ $lendings->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <p class="font-semibold text-blue-950">{{ $lending->user->name }}</p>
                                        <p class="text-sm text-blue-950/60">{{ ucfirst($lending->user->role->value) }}</p>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-slate-100 shrink-0 overflow-hidden">
                                                @if ($lending->item->imageUrl())
                                                    <img src="{{ $lending->item->imageUrl() }}" alt="{{ $lending->item->name }}"
                                                        class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-blue-950">{{ $lending->item->name }}</p>
                                                <p class="text-sm text-blue-950/60">{{ $lending->item->code }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-blue-950 align-top">
                                        {{ $lending->borrow_at->format('M j, Y') }}<br>{{ $lending->borrow_at->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-blue-950 align-top">
                                        {{ $lending->return_at->format('M j, Y') }}<br>{{ $lending->return_at->format('H:i') }}
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <span
                                            class="inline-block {{ $badge }} text-sm font-medium px-3 py-1 rounded-lg">{{ $status }}</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <button type="button"
                                            onclick="document.getElementById('modal-details-{{ $lending->id }}').showModal()"
                                            class="flex items-center gap-2 border border-gray-300 text-blue-950 text-sm rounded-lg px-3 py-2 whitespace-nowrap hover:bg-gray-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            Details
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-blue-950/50">
                                        No lending history found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $lendings->links() }}
                </div>

            </main>
        </div>
    </div>

    <!-- Pop-up Borrowing Details -->
    @foreach ($lendings as $lending)
        @include('partials.lending-details', ['lending' => $lending, 'showBorrower' => true])
    @endforeach

    @include('partials.datepicker-assets')
@endsection