<x-guest-layout>
    <div class="text-center mb-8">
        <h2 class="text-2xl font-extrabold text-primary">Buat Kata Sandi Baru</h2>
        <p class="text-gray-500 mt-2 text-sm">Silakan buat kata sandi baru untuk akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-4">
            <x-input-label for="username" :value="__('Username Akun')" />
            <x-text-input id="username" class="block mt-1 w-full bg-gray-100 text-gray-500" type="text" name="username" :value="old('username', $request->query('username'))" required readonly />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="password" :value="__('Kata Sandi Baru')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mb-6">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold uppercase tracking-widest text-white bg-primary hover:bg-[#004D40] transition duration-150 ease-in-out">
            SIMPAN SANDI BARU
        </button>
    </form>
</x-guest-layout>