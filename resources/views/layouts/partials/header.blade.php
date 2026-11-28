<header class="flex items-center justify-between px-8 py-5 bg-[#EAEEFF] border-r border-[#C0CADD]">
    <div class="flex items-center gap-4">
        <button type="button" class="text-slate-700">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div>
            @php($isAdmin = auth()->user()?->isAdmin())
            <p class="text-sm font-semibold text-slate-800">{{ $isAdmin ? 'Welcome, Admin' : 'Welcome!' }}</p>
            <p class="text-xs text-slate-500">
                {{ $isAdmin ? 'Manage all school lending history here.' : "Find the items you're looking for." }}
            </p>
        </div>
    </div>
    <div class="w-9 h-9 rounded-full bg-[#173863] flex items-center justify-center text-white shadow-sm">
        <a href="{{ route('profile') }}">
            <img src="{{ asset('images/user/image.png') }}" alt="User Profile"
                class="w-9 h-9 object-cover rounded-full">
        </a>
    </div>
</header>