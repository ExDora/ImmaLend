@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="min-h-screen flex">

        <!-- ============ SIDEBAR (Admin) ============ -->

        <!-- ============ MAIN ============ -->
        <div class="flex-1 min-w-0">

            <!-- HEADER -->

            <main class="p-8">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-extrabold text-[#173863]">Item Requests</h1>
                        <p class="text-sm text-[#173863]/70 mt-1">New items requested by students and teachers.</p>
                    </div>

                    @if ($pendingCount > 0)
                        <form method="POST" action="{{ route('admin.item-requests.read-all') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-[#173863] text-sm font-semibold px-5 py-3 rounded-xl whitespace-nowrap">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                Mark all as read ({{ $pendingCount }})
                            </button>
                        </form>
                    @endif
                </div>

                @if (session('success'))
                    <div class="mt-6 p-3 bg-green-100 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- SEARCH -->
                <form method="GET" action="{{ route('admin.item-requests') }}" class="flex items-center gap-3 mt-6">
                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-3 flex-1">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by item or requester"
                            class="w-full text-sm text-slate-600 placeholder-slate-400 outline-none bg-transparent">
                        <button type="submit" aria-label="Search">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </button>
                    </div>

                    @if (request()->filled('search'))
                        <a href="{{ route('admin.item-requests') }}"
                            class="text-sm font-semibold text-slate-500 hover:text-slate-700 underline whitespace-nowrap">Reset</a>
                    @endif
                </form>

                <!-- TABLE -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mt-6 overflow-hidden">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm font-semibold text-slate-500">
                                <th class="px-6 py-4 w-16">No.</th>
                                <th class="px-6 py-4">Requester</th>
                                <th class="px-6 py-4">Requested Item</th>
                                <th class="px-6 py-4">Category</th>
                                <th class="px-6 py-4">Reason</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($requests as $itemRequest)
                                @php
                                    $badge = match ($itemRequest->status) {
                                        'read' => 'bg-sky-100 text-sky-700',
                                        'added' => 'bg-green-100 text-green-700',
                                        default => 'bg-amber-100 text-amber-700',
                                    };
                                    $statusLabel = match ($itemRequest->status) {
                                        'read' => 'Read',
                                        'added' => 'Item added',
                                        default => 'New',
                                    };
                                @endphp
                                <tr class="{{ $itemRequest->status === 'pending' ? 'bg-amber-50/40' : '' }}">
                                    <td class="px-6 py-4 text-slate-500 align-top">{{ $requests->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <p class="font-semibold text-slate-700">{{ $itemRequest->requester_name }}</p>
                                        <p class="text-xs text-slate-400">{{ $itemRequest->class_name }}</p>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-slate-700 align-top">{{ $itemRequest->item_name }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-500 align-top">{{ $itemRequest->category }}</td>
                                    <td class="px-6 py-4 text-slate-600 align-top max-w-xs">{{ $itemRequest->reason }}</td>
                                    <td class="px-6 py-4 text-slate-600 align-top whitespace-nowrap">
                                        {{ $itemRequest->created_at->format('M j, Y') }}<br><span
                                            class="text-xs text-slate-400">{{ $itemRequest->created_at->format('H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <span
                                            class="text-xs font-semibold {{ $badge }} px-3 py-1.5 rounded-full whitespace-nowrap">{{ $statusLabel }}</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        @if ($itemRequest->status === 'added')
                                            <span class="text-xs text-slate-400">-</span>
                                        @else
                                            <div class="flex items-center gap-2">
                                                @if ($itemRequest->status === 'pending')
                                                    <form method="POST"
                                                        action="{{ route('admin.item-requests.read', $itemRequest->id) }}">
                                                        @csrf
                                                        <button type="submit"
                                                            class="whitespace-nowrap bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-semibold px-3 py-2 rounded-lg">Mark
                                                            as read</button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('items.create', ['request' => $itemRequest->id]) }}"
                                                    class="whitespace-nowrap bg-[#173863] hover:bg-[#0F2A4D] text-white text-xs font-semibold px-3 py-2 rounded-lg">Add
                                                    item</a>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-slate-400">
                                        No item requests yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-8">
                    {{ $requests->links() }}
                </div>

            </main>
        </div>
    </div>
@endsection