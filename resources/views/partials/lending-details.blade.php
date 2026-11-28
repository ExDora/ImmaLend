{{--
Pop-up "Borrowing Details" (desain: LONGNAME / Borrowing Details).
Dipakai di My Borrowings, Borrowing History (user), dan Lending History (admin).

Variabel:
$lending : model Lending (relasi item.category sudah dimuat)
$showBorrower : (opsional) true -> tampilkan nama peminjam (untuk admin)
--}}
<dialog id="modal-details-{{ $lending->id }}"
    class="m-auto bg-[#EEF2F6] rounded-3xl w-full max-w-sm p-6 backdrop:bg-black/50">

    <form method="dialog" class="absolute top-4 right-4">
        <button class="text-slate-700 hover:text-slate-900" aria-label="Close">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </form>

    <h2 class="text-lg font-bold text-[#082B6D] text-center mb-4">Borrowing Details</h2>

    <div class="text-sm text-slate-700 leading-relaxed space-y-1">
        @if (!empty($showBorrower))
            <p><span class="font-semibold text-[#082B6D]">Borrower:</span> {{ $lending->user->name }}
                ({{ ucfirst($lending->user->role->value) }})</p>
        @endif
        <p><span class="font-semibold text-[#082B6D]">Item Name:</span> {{ $lending->item->name }}</p>
        <p><span class="font-semibold text-[#082B6D]">Item Code:</span> {{ $lending->item->code }}</p>
        <p><span class="font-semibold text-[#082B6D]">Category:</span> {{ $lending->item->category->name }}</p>
        <p><span class="font-semibold text-[#082B6D]">Amount:</span> {{ $lending->amount }}</p>
        <p><span class="font-semibold text-[#082B6D]">Date:</span>
            {{ $lending->borrow_at->format('d F, H:i') }} - {{ $lending->return_at->format('d F Y, H:i') }}
        </p>
        <p><span class="font-semibold text-[#082B6D]">Location:</span> {{ $lending->item->location }}</p>
        <p><span class="font-semibold text-[#082B6D]">Condition:</span> {{ ucfirst($lending->item->condition) }}</p>
        <p><span class="font-semibold text-[#082B6D]">Borrowing Purpose:</span> {{ $lending->reason }}</p>
        @if ($lending->item->specifications)
            <p class="pt-1"><span class="font-semibold text-[#082B6D]">Specifications:</span></p>
            <p class="text-slate-600">{{ $lending->item->specifications }}</p>
        @endif
    </div>
</dialog>