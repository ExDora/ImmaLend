@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="min-h-screen flex">

        <!-- ============ SIDEBAR (Admin) ============ -->

        <!-- ============ MAIN ============ -->
        <div class="flex-1 min-w-0">

            <!-- HEADER -->

            <main class="p-8">

                <h1 class="text-3xl font-extrabold text-[#173863]">Inventory</h1>
                <p class="text-sm text-[#173863]/70 mt-1">Manage all school items and their availability.</p>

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
                <form method="GET" action="{{ route('inventory') }}"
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

                    <select name="status" onchange="this.form.submit()"
                        class="bg-white border border-slate-200 rounded-xl px-4 py-3 w-full lg:w-56 text-sm text-slate-500 outline-none">
                        <option value="">All Status</option>
                        <option value="available" @selected(request('status') === 'available')>Available</option>
                        <option value="out" @selected(request('status') === 'out')>Out of Stock</option>
                    </select>

                    <div class="flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-4 py-3 flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search items"
                            class="w-full text-sm text-slate-600 placeholder-slate-400 outline-none bg-transparent">
                        <button type="submit" aria-label="Search">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                            </svg>
                        </button>
                    </div>

                    @if (request()->hasAny(['category', 'status', 'search']))
                        <a href="{{ route('inventory') }}"
                            class="text-sm font-semibold text-slate-500 hover:text-slate-700 underline whitespace-nowrap">Reset</a>
                    @endif

                    <a href="{{ route('items.create') }}"
                        class="flex items-center justify-center gap-2 bg-[#173863] hover:bg-[#0F2A4D] text-white text-sm font-semibold px-5 py-3 rounded-xl whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                        </svg>
                        Add new item
                    </a>
                </form>

                <!-- TABLE -->
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm mt-6 overflow-hidden">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-sm font-semibold text-slate-500">
                                <th class="px-6 py-4 w-16">No.</th>
                                <th class="px-6 py-4">Items</th>
                                <th class="px-6 py-4">Category</th>
                                <th class="px-6 py-4">Code</th>
                                <th class="px-6 py-4">Quantity</th>
                                <th class="px-6 py-4">Available</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($items as $item)
                                <tr>
                                    <td class="px-6 py-4 text-slate-500">{{ $items->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-slate-100 shrink-0 overflow-hidden">
                                                @if ($item->imageUrl())
                                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->name }}"
                                                        class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <span class="font-medium text-slate-700" title="{{ $item->name }}">
                                                {{ \Illuminate\Support\Str::limit($item->name, 16) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $item->category->name === 'Room' ? 'Facilities' : $item->category->name }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">{{ $item->code }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $item->quantity }}</td>
                                    <td
                                        class="px-6 py-4 {{ $item->available === 0 ? 'text-red-600 font-semibold' : 'text-slate-500' }}">
                                        {{ $item->available }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('items.edit', $item->id) }}"
                                                class="flex items-center gap-1.5 bg-[#173863] hover:bg-[#0F2A4D] text-white text-xs font-semibold px-3 py-2 rounded-lg">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <button type="button"
                                                onclick="document.getElementById('modal-delete-{{ $item->id }}').showModal()"
                                                class="w-8 h-8 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"
                                                aria-label="Delete {{ $item->name }}">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                        No items found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-8">
                    {{ $items->links() }}
                </div>

            </main>
        </div>
    </div>

    <!-- Pop-up konfirmasi hapus -->
    @foreach ($items as $item)
        @include('partials.confirm-dialog', [
            'id' => 'modal-delete-' . $item->id,
            'title' => 'Delete Item',
            'message' => 'Are you sure you want to delete ' . $item->name . '? This cannot be undone.',
            'action' => route('items.destroy', $item->id),
            'method' => 'DELETE',
            'confirm' => 'Delete',
            'danger' => true,
        ])
    @endforeach
@endsection