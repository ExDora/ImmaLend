@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="min-h-screen flex">

        <!-- ============ SIDEBAR (Admin) ============ -->

        <!-- ============ MAIN ============ -->

        <div class="flex-1 min-w-0">

            <!-- HEADER -->


            <main class="p-8">

                <h1 class="text-3xl font-extrabold text-[#173863]">Return Confirmation</h1>
                <p class="text-sm text-[#173863]/70 mt-1">Confirm returned items and update their status</p>

                <!-- TAB UNDERLINE -->
                <div class="flex items-center gap-10 border-b border-slate-200 mt-6">
                    <div class="pb-3 border-b-2 border-[#173863] w-20"></div>
                </div>

                @if (session('success'))
                    <div class="mt-6 p-3 bg-green-100 text-green-700 text-sm rounded-lg border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-6 p-3 bg-red-100 text-red-700 text-sm rounded-lg border border-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- FILTERS -->
                <form method="GET" action="{{ route('admin.return-confirmation') }}"
                    class="flex flex-col lg:flex-row lg:items-center gap-3 mt-6">

                    <select name="category" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-4 py-3 w-full lg:w-56 text-sm text-slate-500 outline-none">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->name }}" @selected(request('category') === $category->name)>
                                {{ $category->name === 'Room' ? 'Facilities' : $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-3 flex-1">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by student or item"
                            class="w-full text-sm text-slate-600 placeholder-slate-400 outline-none bg-transparent">
                        <button type="submit" aria-label="Search">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </button>
                    </div>

                    <div class="relative flex items-center bg-white border border-slate-200 rounded-xl w-full lg:w-64">
                        <input type="text" name="date" value="{{ request('date') }}" placeholder="Select date"
                            data-datepicker data-autosubmit
                            class="w-full bg-transparent px-4 py-3 pr-10 text-sm text-slate-600 placeholder-slate-400 outline-none">
                        <svg class="w-4 h-4 text-slate-400 shrink-0 absolute right-4 pointer-events-none" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3.75 7.5h16.5M4.5 6h15a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75h-15a.75.75 0 01-.75-.75V6.75A.75.75 0 014.5 6z" />
                        </svg>
                    </div>

                    @if (request()->hasAny(['category', 'search', 'date']))
                        <a href="{{ route('admin.return-confirmation') }}"
                            class="text-sm font-semibold text-slate-500 hover:text-slate-700 underline whitespace-nowrap">Reset</a>
                    @endif
                </form>

                <!-- TABLE -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mt-6 overflow-hidden">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm font-semibold text-slate-500">
                                <th class="px-6 py-4 w-16">No</th>
                                <th class="px-6 py-4">Username</th>
                                <th class="px-6 py-4">Items</th>
                                <th class="px-6 py-4">Loan Date</th>
                                <th class="px-6 py-4">Expected Return</th>
                                <th class="px-6 py-4">Return Date</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($lendings as $lending)
                                <tr>
                                    <td class="px-6 py-4 text-slate-500 align-top">{{ $lendings->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <p class="font-semibold text-slate-700">{{ $lending->user->name }}</p>
                                        <p class="text-xs text-slate-400">{{ ucfirst($lending->user->role->value) }}</p>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-slate-100 shrink-0 overflow-hidden">
                                                @if ($lending->item->imageUrl())
                                                    <img src="{{ $lending->item->imageUrl() }}" alt="{{ $lending->item->name }}"
                                                        class="w-full h-full object-cover rounded-lg">
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-medium text-slate-700">
                                                    {{ \Illuminate\Support\Str::limit($lending->item->name, 14) }}</p>
                                                <p class="text-xs text-slate-400">{{ $lending->item->code }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 align-top">
                                        {{ $lending->borrow_at->format('F j, Y') }}<br><span
                                            class="text-xs text-slate-400">{{ $lending->borrow_at->format('H:i') }}</span></td>
                                    <td class="px-6 py-4 text-slate-600 align-top">
                                        {{ $lending->return_at->format('F j, Y') }}<br><span
                                            class="text-xs text-slate-400">{{ $lending->return_at->format('H:i') }}</span></td>
                                    <td class="px-6 py-4 text-slate-600 align-top">
                                        {{ $lending->return_requested_at?->format('F j, Y') ?? '-' }}<br><span
                                            class="text-xs text-slate-400">{{ $lending->return_requested_at?->format('H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-4 align-top">
                                        <button type="button"
                                            onclick="document.getElementById('modal-confirm-{{ $lending->id }}').showModal()"
                                            class="bg-[#173863] hover:bg-[#0F2A4D] text-white text-xs font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">Confirm
                                            Return</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                        No items are waiting for return confirmation.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-8">
                    {{ $lendings->links() }}
                </div>

            </main>
        </div>
    </div>

    <!-- Pop-up Confirm Return? (desain: Frame 199) -->
    @foreach ($lendings as $lending)
        @include('partials.confirm-dialog', [
            'id' => 'modal-confirm-' . $lending->id,
            'title' => 'Confirm Return?',
            'message' => 'Make sure the item has been returned before confirming.',
            'action' => route('lendings.return'),
            'fields' => ['lending_id' => $lending->id],
            'confirm' => 'Confirm',
        ])
    @endforeach

    @include('partials.datepicker-assets')
@endsection