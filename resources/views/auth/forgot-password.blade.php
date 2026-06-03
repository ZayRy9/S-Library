<x-guest-layout>
    <div class="text-center mb-8">
        <img src="{{ asset('images/S-Library.png') }}" alt="Logo S-Library" style="width: 100px; height: 100px;" class="mx-auto mb-4 object-contain">
        <h1 class="text-primary flex justify-center items-center gap-1">
            <span style="font-family: 'Hicheta', cursive; font-size: 3.5rem; line-height: 1;">S</span>
            <span class="text-3xl font-extrabold tracking-widest mt-2">-Library</span>
        </h1>
        <p class="text-gray-500 mt-2 text-sm">Lupa Kata Sandi Pustakawan</p>
    </div>

    <div class="mb-6 text-sm text-gray-600 text-center">
        {{ __('Masukkan Email Admin yang terdaftar. Kami akan mengirimkan tautan reset kata sandi ke kotak masuk email Anda.') }}
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />
    <x-auth-session-status class="mb-4 text-red-600" :status="session('error')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="relative mb-6">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            
            <input id="login" type="email" name="login" value="{{ old('login') }}" required autofocus
                class="pl-10 block w-full rounded-lg border-gray-300 bg-white focus:border-primary focus:ring-primary shadow-sm"
                placeholder="Email Admin">
            
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a href="{{ route('login') }}" class="text-sm text-primary hover:underline">Kembali ke Login</a>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold tracking-widest text-white bg-primary hover:bg-[#004D40] focus:outline-none transition duration-150 ease-in-out">
                KIRIM LINK EMAIL
            </button>
        </div>
    </form>
</x-guest-layout>