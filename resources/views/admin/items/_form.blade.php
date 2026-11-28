{{--
Form tambah / ubah barang (dipakai create.blade.php dan edit.blade.php).

Variabel:
$item : model Item saat edit, null saat tambah baru
$categories : daftar kategori
$action : URL tujuan form
$submitLabel : teks tombol simpan
--}}
@php($prefill = $prefill ?? [])
<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
    class="border border-gray-200 rounded-2xl p-8 max-w-6xl">
    @csrf
    @if ($item)
        @method('PUT')
    @endif

    @if (!empty($itemRequest))
        <div class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl text-sm text-blue-950">
            <p class="font-semibold">Responding to an item request</p>
            <p>{{ $itemRequest->requester_name }} ({{ $itemRequest->class_name }}) requested
                <strong>{{ $itemRequest->item_name }}</strong>.
            </p>
            <p class="text-blue-950/70 mt-1">Reason: {{ $itemRequest->reason }}</p>
        </div>
        <input type="hidden" name="item_request_id" value="{{ $itemRequest->id }}">
    @endif

    @if ($errors->any())
        <div class="mb-6 p-3 bg-red-100 text-red-700 text-sm rounded-lg border border-red-200 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-2 gap-10">

        <!-- Left: image upload -->
        <div>
            <p class="font-semibold text-blue-950 mb-3">Item Image</p>

            <label for="image"
                class="relative cursor-pointer border-2 border-dashed border-indigo-200 bg-indigo-50/60 rounded-2xl flex flex-col items-center justify-center min-h-[260px] px-6 text-center overflow-hidden">

                <img id="image-preview" @if ($item?->imageUrl()) src="{{ $item->imageUrl() }}" @endif
                    alt="Item image preview"
                    class="{{ $item?->imageUrl() ? '' : 'hidden' }} absolute inset-0 w-full h-full object-contain bg-white p-2">

                <div id="image-placeholder" class="{{ $item?->imageUrl() ? 'hidden' : '' }}">
                    <svg class="w-10 h-10 text-blue-600 mb-3 mx-auto" fill="none" stroke="currentColor"
                        stroke-width="1.5" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <circle cx="8.5" cy="9.5" r="1.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5-9 9" />
                    </svg>
                    <p class="font-semibold text-blue-950">Upload Item Image</p>
                    <p class="text-sm text-blue-950/60 mt-1">PNG, JPG, JPEG, up to 2 MB</p>
                </div>
            </label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg" class="hidden">

            <p class="text-sm text-blue-950/60 mt-3">
                {{ $item ? 'Choose a new image to replace the current one.' : 'This image will represent the item in the inventory.' }}
            </p>
        </div>

        <!-- Right: name + code -->
        <div class="space-y-6">
            <div>
                <label for="name" class="block font-semibold text-blue-950 mb-2">Item name <span
                        class="text-red-500">*</span></label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $item?->name ?? ($prefill['name'] ?? '')) }}" placeholder="Enter item name"
                    required maxlength="100"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 placeholder-blue-950/40 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
            </div>
            <div>
                <label for="code" class="block font-semibold text-blue-950 mb-2">Item Code <span
                        class="text-red-500">*</span></label>
                <input type="text" id="code" name="code" value="{{ old('code', $item?->code) }}"
                    placeholder="Enter unique item code" required maxlength="30"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 placeholder-blue-950/40 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
                <p class="text-sm text-blue-950/60 mt-2">Example: TEK-011, MUS-009, RM-006</p>
            </div>
        </div>
    </div>

    <!-- Category -->
    <div class="mt-8">
        <label for="category_id" class="block font-semibold text-blue-950 mb-2">Category <span
                class="text-red-500">*</span></label>
        <select id="category_id" name="category_id" required
            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
            <option value="">Select category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $item?->category_id ?? ($prefill['category_id'] ?? null)) === $category->id)>
                    {{ $category->name === 'Room' ? 'Facilities' : $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Quantity -->
    <div class="mt-8">
        <label for="quantity" class="block font-semibold text-blue-950 mb-2">Quantity <span
                class="text-red-500">*</span></label>
        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $item?->quantity) }}"
            placeholder="Enter total quantity" required min="1" max="9999"
            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 placeholder-blue-950/40 focus:outline-none focus:ring-2 focus:ring-blue-900/30">
        <p class="text-sm text-blue-950/60 mt-2">
            Total number of this item in inventory
            @if ($item && $item->quantity > $item->available)
                (currently borrowed: {{ $item->quantity - $item->available }})
            @endif
        </p>
    </div>

    <div class="border-t border-gray-200 mt-10 pt-6 flex items-center justify-end gap-4">
        <a href="{{ route('inventory') }}"
            class="bg-[#B6B6B6] hover:bg-[#a3a3a3] text-slate-900 font-semibold px-8 py-3 rounded-xl transition">
            Cancel
        </a>
        <button type="submit"
            class="bg-[#173863] hover:bg-[#0F2A4D] text-white font-semibold px-8 py-3 rounded-xl transition">
            {{ $submitLabel }}
        </button>
    </div>
</form>

<script>
    // Pratinjau gambar yang baru dipilih
    document.getElementById('image').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (!file) {
            return;
        }

        const preview = document.getElementById('image-preview');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        document.getElementById('image-placeholder').classList.add('hidden');
    });
</script>