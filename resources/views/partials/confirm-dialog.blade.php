{{--
Pop-up konfirmasi bergaya desain (Frame 198 "Return Item" dan Frame 199 "Confirm Return?").

Variabel:
$id : id dialog, dibuka dengan document.getElementById(id).showModal()
$title : judul
$message : teks penjelasan
$action : URL tujuan form (POST)
$fields : (opsional) array name => value untuk input hidden
$confirm : teks tombol kanan (Return / Confirm / Yes, cancel)
$danger : (opsional) true -> tombol kanan merah
$method : (opsional) 'DELETE' / 'PUT' untuk method spoofing (default POST)
--}}
<dialog id="{{ $id }}" class="m-auto bg-[#EEF2F6] rounded-2xl w-full max-w-sm p-6 text-center backdrop:bg-black/50">
    <h2 class="text-xl font-extrabold text-slate-900">{{ $title }}</h2>
    <p class=" text-sm text-slate-800 mt-3">{{ $message }}</p>

        <form method="POST" action="{{ $action }}" class="mt-6 grid grid-cols-2 gap-4">
            @csrf
            @if (!empty($method))
                @method($method)
            @endif
            @foreach ($fields ?? [] as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach

            <button type="button" onclick="this.closest('dialog').close()" class="bg-[#B6B6B6] hover:bg-[#a3a3a3] text-slate-900 font-semibold py-3 rounded-lg transition">
            Cancel
        </button>
        <button type=" submit"
                class="{{ !empty($danger) ? 'bg-red-600 hover:bg-red-700' : 'bg-[#082B6D] hover:bg-[#061f4f]' }} text-white font-semibold py-3 rounded-lg transition">
                {{ $confirm }}
            </button>
        </form>
</dialog>