@extends('layouts.app')

@section('title', $title)

@section('content')

    <main class="p-8">

        <h1 class="text-3xl font-extrabold text-[#173863]">My Borrowings</h1>
        <p class="text-sm text-[#173863]/70 mt-1">Check your borrowing status</p>

        @if (session('success'))
            <div class="mt-4 p-3 bg-green-100 text-green-700 text-sm rounded-lg border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 p-3 bg-red-100 text-red-700 text-sm rounded-lg border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <!-- TABS -->
        <div class="flex items-center gap-8 border-b border-slate-200 mt-6 overflow-x-auto">

            <a href="{{ route('lendings.index', ['tab' => 'current']) }}"
                class="flex items-center gap-2 pb-3 text-sm font-semibold whitespace-nowrap {{ $activeTab === 'current' ? 'border-b-2 border-[#173863] text-[#173863]' : 'text-slate-400 font-medium' }}">
                <span
                    class="w-6 h-6 rounded-md flex items-center justify-center shrink-0 {{ $activeTab === 'current' ? 'bg-[#173863] text-white' : 'bg-slate-100 text-slate-400' }}">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 7.5l-8.25 4.5-8.25-4.5M3.75 7.5v9a1.5 1.5 0 001.5 1.5h13.5a1.5 1.5 0 001.5-1.5v-9M3.75 7.5L12 3l8.25 4.5" />
                    </svg>
                </span>
                Currently Borrowing ({{ $counts['current'] }})
            </a>

            <a href="{{ route('lendings.index', ['tab' => 'upcoming']) }}"
                class="flex items-center gap-2 pb-3 text-sm font-semibold whitespace-nowrap {{ $activeTab === 'upcoming' ? 'border-b-2 border-amber-500 text-amber-600' : 'text-slate-400 font-medium' }}">
                <span class="w-6 h-6 rounded-md flex items-center justify-center shrink-0 bg-amber-50 text-amber-500">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 7.5H3.75m16.5 0v10.5a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5V7.5m16.5 0L12 3 3.75 7.5M12 3v4.5" />
                    </svg>
                </span>
                Upcoming ({{ $counts['upcoming'] }})
            </a>

            <a href="{{ route('lendings.index', ['tab' => 'pending']) }}"
                class="flex items-center gap-2 pb-3 text-sm font-semibold whitespace-nowrap {{ $activeTab === 'pending' ? 'border-b-2 border-violet-500 text-violet-600' : 'text-slate-400 font-medium' }}">
                <span class="w-6 h-6 rounded-md flex items-center justify-center shrink-0 bg-violet-50 text-violet-500">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.75V12l3 1.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                Pending Approval ({{ $counts['pending'] }})
            </a>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mt-6">
            <table class="w-full table-fixed text-left">
                <colgroup>
                    <col class="w-[5%]">
                    <col class="w-[27%]">
                    <col class="w-[13%]">
                    <col class="w-[13%]">
                    <col class="w-[12%]">
                    <col class="w-[30%]">
                </colgroup>
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-sm font-semibold text-slate-500">
                        <th class="px-3 py-3">No.</th>
                        <th class="px-3 py-3">Items</th>
                        <th class="px-3 py-3">Loan Date</th>
                        <th class="px-3 py-3">Return Date</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($lendings as $lending)
                        @php
                            $status = $lending->displayStatus();
                            $badge = match ($status) {
                                'Pending' => 'bg-violet-100 text-violet-700',
                                'Upcoming' => 'bg-amber-100 text-amber-700',
                                'Borrowed' => 'bg-blue-100 text-blue-700',
                                'Overdue' => 'bg-red-100 text-red-700',
                                'Waiting confirmation' => 'bg-sky-100 text-sky-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp
                        <tr>
                            <td class="px-3 py-3 text-slate-500 align-top">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 align-top">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-slate-100 shrink-0 overflow-hidden">
                                        @if ($lending->item->imageUrl())
                                            <img src="{{ $lending->item->imageUrl() }}" alt="{{ $lending->item->name }}"
                                                class="w-full h-full object-cover rounded-lg">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-700 truncate">{{ $lending->item->name }}</p>
                                        <p class="text-xs text-slate-400 truncate">{{ $lending->item->code }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-slate-600 align-top">{{ $lending->borrow_at->format('M d, Y') }}<br>
                                <span class="text-xs text-slate-400">{{ $lending->borrow_at->format('H:i') }}</span>
                            </td>
                            <td class="px-3 py-3 text-slate-600 align-top">{{ $lending->return_at->format('M d, Y') }}<br>
                                <span class="text-xs text-slate-400">{{ $lending->return_at->format('H:i') }}</span>
                            </td>
                            <td class="px-3 py-3 align-top">
                                <span
                                    class="text-xs font-semibold {{ $badge }} px-3 py-1.5 rounded-full inline-block">{{ $status }}</span>
                            </td>
                            <td class="px-3 py-3 align-top">
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                        onclick="document.getElementById('modal-details-{{ $lending->id }}').showModal()"
                                        class="whitespace-nowrap bg-white border border-slate-200 text-slate-600 text-xs font-semibold px-3 py-2 rounded-lg">View
                                        Details</button>

                                    @if ($lending->status === \App\Enums\LendingStatus::ReturnRequested)
                                        {{-- Sudah menekan Return, tinggal menunggu admin --}}
                                        <span
                                            class="whitespace-nowrap bg-sky-50 text-sky-700 text-xs font-semibold px-3 py-2 rounded-lg">Waiting
                                            for admin</span>
                                    @elseif ($activeTab === 'current')
                                        <button type="button"
                                            onclick="document.getElementById('modal-return-{{ $lending->id }}').showModal()"
                                            class="whitespace-nowrap bg-[#173863] hover:bg-[#0F2A4D] text-white text-xs font-semibold px-3 py-2 rounded-lg">Return
                                            Item</button>
                                    @else
                                        <button type="button"
                                            onclick="document.getElementById('modal-cancel-{{ $lending->id }}').showModal()"
                                            class="whitespace-nowrap bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-2 rounded-lg">Cancel</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center text-slate-400">
                                Belum ada peminjaman di tab ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ============ POP-UP (satu set per peminjaman) ============ -->
        @foreach ($lendings as $lending)
            {{-- Borrowing Details --}}
            @include('partials.lending-details', ['lending' => $lending])

            @if ($activeTab === 'current')
                {{-- Return Item (desain: Frame 198) --}}
                @include('partials.confirm-dialog', [
                    'id' => 'modal-return-' . $lending->id,
                    'title' => 'Return Item',
                    'message' => 'Are you sure you have returned this item to the admin?',
                    'action' => route('lendings.return-request', $lending->id),
                    'confirm' => 'Return',
                ])
            @else
                {{-- Cancel --}}
                @include('partials.confirm-dialog', [
                    'id' => 'modal-cancel-' . $lending->id,
                    'title' => 'Cancel Borrowing',
                    'message' => 'Are you sure you want to cancel this borrowing?',
                    'action' => route('lendings.cancel', $lending->id),
                    'confirm' => 'Yes, Cancel',
                    'danger' => true,
                ])
            @endif
        @endforeach

    </main>

@endsection