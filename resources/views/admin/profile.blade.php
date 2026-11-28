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
                <div class="border border-gray-200 rounded-2xl p-10 max-w-3xl">

                    <div class="flex items-center gap-6 mb-8">
                        <div>
                            <h1 class="text-2xl font-bold text-blue-950">{{ $user->name }}</h1>
                            <p class="text-blue-950/60">{{ $user->role->label() }}</p>
                        </div>
                    </div>

                    <h2 class="text-xl font-bold text-blue-950">Account Information</h2>
                    <div class="border-b-2 border-blue-950 w-full mb-8 mt-2"></div>

                    <div class="grid grid-cols-2 gap-x-16 gap-y-6">
                        <div>
                            <p class="font-semibold text-blue-950 mb-2">Full Name</p>
                            <input type="text" value="{{ $user->name }}" readonly
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 focus:outline-none">
                        </div>
                        <div>
                            <p class="font-semibold text-blue-950 mb-2">Email</p>
                            <input type="text" value="{{ $user->email }}" readonly
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 focus:outline-none">
                        </div>
                        <div>
                            <p class="font-semibold text-blue-950 mb-2">Role</p>
                            <input type="text" value="{{ $user->role->label() }}" readonly
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 focus:outline-none">
                        </div>
                        <div>
                            <p class="font-semibold text-blue-950 mb-2">Status</p>
                            <input type="text" value="{{ ucfirst($user->status->value) }}" readonly
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-blue-950 focus:outline-none">
                        </div>
                    </div>

                    <!-- Logout -->
                    <div class="flex justify-end mt-10 pt-6 border-t border-gray-200">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>
@endsection