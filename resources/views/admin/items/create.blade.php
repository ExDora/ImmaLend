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
                <h1 class="text-3xl font-extrabold text-[#173863]">Add New Item</h1>
                <p class="text-sm text-[#173863]/70 mt-1 mb-8">Add a new inventory item to the system.</p>

                @include('admin.items._form', [
                    'item' => null,
                    'categories' => $categories,
                    'itemRequest' => $itemRequest ?? null,
                    'prefill' => $prefill ?? [],
                    'action' => route('items.store'),
                    'submitLabel' => 'Save Item',
                ])
            </main>
        </div>
    </div>
@endsection