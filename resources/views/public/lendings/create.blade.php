@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="min-h-screen flex">

        <!-- ============ SIDEBAR ============ -->

        <!-- ============ MAIN ============ -->
        <div class="flex-1 min-w-0">

            <!-- HEADER -->

            <main class="p-8">
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                    <!-- ============ LEFT COLUMN: ITEM PREVIEW ============ -->
                    <div class="xl:col-span-1 flex flex-col gap-6 h-full">

                        <!-- ITEM IMAGE + INFO CARD -->
                        <div class="bg-[#EEF2F6] border border-[#B6B6B6] rounded-2xl p-5 shrink-0">
                            <div class="bg-white rounded-xl h-44 flex items-center justify-center overflow-hidden">
                                @if ($item->imageUrl())
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}"
                                        class="h-full w-full object-contain">
                                @else
                                    <svg class="w-20 h-16 text-slate-300" viewBox="0 0 48 32" fill="none" stroke="currentColor"
                                        stroke-width="1.5">
                                        <rect x="6" y="4" width="36" height="20" rx="2" />
                                        <path d="M18 28h12M24 24v4" stroke-linecap="round" />
                                    </svg>
                                @endif
                            </div>

                            <span
                                class="inline-block mt-4 text-[11px] font-semibold bg-blue-100 text-[#082B6D] px-2.5 py-1 rounded-full">
                                {{ $item->category->name }}
                            </span>

                            <p class="text-sm font-bold text-[#082B6D] mt-2">{{ $item->name }}</p>

                            <div class="flex items-center justify-between mt-2">
                                <span class="flex items-center gap-1.5 text-xs text-green-600 font-medium">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    Available
                                </span>
                                <span class="text-xs text-slate-500">{{ $item->available }}
                                    {{ $item->available === 1 ? 'unit' : 'units' }}</span>
                            </div>
                        </div>

                        <!-- ITEM DETAILS CARD -->
                        <div class="bg-[#EEF2F6] border border-[#B6B6B6] rounded-2xl p-6 flex-1">
                            <h2 class="text-lg font-bold text-[#082B6D] text-center mb-4">Item Details</h2>

                            <div class="text-sm text-slate-700 leading-relaxed space-y-0.5">
                                <p><span class="font-semibold text-[#082B6D]">Item Name:</span> {{ $item->name }}</p>
                                <p><span class="font-semibold text-[#082B6D]">Item Code:</span> {{ $item->code }}</p>
                                <p><span class="font-semibold text-[#082B6D]">Category:</span> {{ $item->category->name }}
                                </p>
                                <p><span class="font-semibold text-[#082B6D]">Location:</span> {{ $item->location }}</p>
                                <p><span class="font-semibold text-[#082B6D]">Condition:</span>
                                    {{ ucfirst($item->condition) }}
                                </p>
                            </div>

                            @if ($item->specifications)
                                <div class="mt-4 text-sm text-slate-700 leading-relaxed">
                                    <p class="font-semibold text-[#082B6D] mb-1">Specifications:</p>
                                    <p>{{ $item->specifications }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- ============ RIGHT COLUMN: FORM ============ -->
                    <div class="xl:col-span-2 bg-[#EEF2F6] border border-[#B6B6B6] rounded-2xl p-8">

                        <div class="text-center mb-6">
                            <h1 class="text-2xl font-extrabold text-[#082B6D]">Item Borrowing Form</h1>
                            <p class="text-sm text-slate-500 mt-1">SMK Kristen Immanuel Pontianak</p>
                        </div>

                        <form action="{{ route('lendings.store') }}" method="POST" class="space-y-5">
                            @csrf

                            @if ($errors->any())
                                <div class="p-3 bg-red-100 text-red-700 text-sm rounded-lg border border-red-200">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div>
                                <label for="name" class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5h-15A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                    </svg>
                                    Name
                                </label>
                                <input type="text" id="name" value="{{ auth()->user()->name }}" readonly
                                    class="w-full bg-slate-100 border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-slate-400 outline-none focus:border-[#082B6D]">
                            </div>

                            <div>
                                <label for="class"
                                    class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                    </svg>
                                    Class
                                </label>
                                <input type="text" id="class"
                                    value="{{ auth()->user()->profile?->schoolClass?->name ?? '-' }}" readonly
                                    class="w-full bg-slate-100 border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#082B6D]">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="item"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.25 7.5l-8.25-4.5L3.75 7.5m16.5 0l-8.25 4.5m8.25-4.5v9l-8.25 4.5m-8.25-13.5l8.25 4.5m-8.25-4.5v9l8.25 4.5m0-9v9" />
                                        </svg>
                                        Item to be borrowed
                                    </label>
                                    <select id="item" name="item_id"
                                        class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#082B6D]">
                                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="amount"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8.25 6h12M8.25 12h12M8.25 18h12M3.75 6h.008v.008H3.75V6zm0 6h.008v.008H3.75V12zm0 6h.008v.008H3.75V18z" />
                                        </svg>
                                        Amount
                                    </label>
                                    <div class="flex items-center bg-white border border-[#B6B6B6] rounded-xl px-4 py-1">
                                        <input type="number" id="amount" name="amount" min="1" max="{{ $item->available }}"
                                            value="{{ old('amount', 1) }}" required
                                            placeholder="Choose the amount of item here"
                                            class="flex-1 py-2 text-sm text-slate-700 placeholder-slate-400 outline-none min-w-0 bg-transparent">
                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="button" data-step="-1"
                                                class="w-7 h-7 rounded-full bg-[#082B6D] text-white flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" d="M5 12h14" />
                                                </svg>
                                            </button>
                                            <button type="button" data-step="1"
                                                class="w-7 h-7 rounded-full bg-[#082B6D] text-white flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="borrow_date"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3.75 7.5h16.5M4.5 6h15a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75h-15a.75.75 0 01-.75-.75V6.75A.75.75 0 014.5 6z" />
                                        </svg>
                                        Borrowing Date
                                    </label>
                                    <input type="text" id="borrow_date" name="borrow_date" data-datepicker data-min="today"
                                        value="{{ old('borrow_date') }}" placeholder="Choose the date here"
                                        class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-500 outline-none focus:border-[#082B6D]">
                                </div>
                                <div>
                                    <label for="return_date"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.75 3v2.25M17.25 3v2.25M3.75 7.5h16.5M4.5 6h15a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75h-15a.75.75 0 01-.75-.75V6.75A.75.75 0 014.5 6z" />
                                        </svg>
                                        Returning Date
                                    </label>
                                    <input type="text" id="return_date" name="return_date" data-datepicker data-min="today"
                                        data-min-from="borrow_date" value="{{ old('return_date') }}"
                                        placeholder="Choose the date here"
                                        class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-500 outline-none focus:border-[#082B6D]">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="borrow_time"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Borrowing Time
                                    </label>
                                    <select id="borrow_time" name="borrow_time"
                                        class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#082B6D]">
                                        @foreach ($timeSlots as $slot)
                                            <option value="{{ $slot }}" @selected(old('borrow_time', '07:00') === $slot)>
                                                {{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="return_time"
                                        class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Returning Time
                                    </label>
                                    <select id="return_time" name="return_time"
                                        class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#082B6D]">
                                        @foreach ($timeSlots as $slot)
                                            <option value="{{ $slot }}" @selected(old('return_time', '15:00') === $slot)>
                                                {{ $slot }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="reason"
                                    class="flex items-center gap-2 text-sm font-semibold text-[#082B6D] mb-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm3.75 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                                    </svg>
                                    Reason for borrowing
                                </label>
                                <textarea id="reason" name="reason" rows="4" required maxlength="500"
                                    placeholder="Explain your reasonings here"
                                    class="w-full bg-white border border-[#B6B6B6] rounded-xl px-4 py-3 text-sm text-slate-700 placeholder-slate-400 outline-none resize-none focus:border-[#082B6D]">{{ old('reason') }}</textarea>
                            </div>

                            <div class="flex items-center gap-4 pt-2">
                                <a href="{{ route('items.index') }}"
                                    class="flex-1 text-center bg-[#B6B6B6] hover:bg-[#a3a3a3] text-white text-sm font-semibold py-3 rounded-xl transition">
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="flex-1 bg-[#082B6D] hover:bg-[#061f4f] text-white text-sm font-semibold py-3 rounded-xl transition">
                                    Submit Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const amountInput = document.getElementById('amount');

        document.querySelectorAll('[data-step]').forEach(function (button) {
            button.addEventListener('click', function () {
                const step = parseInt(button.dataset.step, 10);
                const min = parseInt(amountInput.min, 10) || 1;
                const max = parseInt(amountInput.max, 10) || Infinity;
                const next = (parseInt(amountInput.value, 10) || min) + step;

                amountInput.value = Math.min(Math.max(next, min), max);
            });
        });
    </script>

    @include('partials.datepicker-assets')
@endsection