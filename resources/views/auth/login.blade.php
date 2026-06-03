<x-guest-layout>
    <!-- Bagian Header (Logo & Judul) -->
    <div class="text-center mb-8">
        <!-- Logo -->
        <!-- Logo -->
<img src="{{ asset('images/S-Library.png') }}" alt="Logo S-Library" style="width: 100px; height: 100px;" class="mx-auto mb-4 object-contain">
        
        <!-- Judul dengan kombinasi Font Hicheta dan Sans-serif -->
        <h1 class="text-primary flex justify-center items-center gap-1">
            <span style="font-family: 'Hicheta', cursive; font-size: 3.5rem; line-height: 1;">S</span>
            <span class="text-3xl font-extrabold tracking-widest mt-2">-Library</span>
        </h1>
        
        <!-- Subjudul -->
        <p class="text-gray-500 mt-2 text-sm">Masuk ke Panel Admin Pustakawan</p>
    </div>

    <!-- Notifikasi Session -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Form Login (Menggunakan Alpine.js x-data untuk fitur Show/Hide Password) -->
    <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }">
        @csrf

        <!-- Input Email -->
        <div class="relative mb-5">
            <!-- Ikon Email -->
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="pl-10 block w-full rounded-lg border-gray-300 bg-white focus:border-primary focus:ring-primary shadow-sm"
                placeholder="Email Pustakawan">
            
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Input Password -->
        <div class="relative mb-6">
            <!-- Ikon Lock -->
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            
            <!-- Input (Type berubah otomatis berdasarkan state Alpine.js) -->
            <input id="password" x-bind:type="showPassword ? 'text' : 'password'" name="password" required
                class="pl-10 pr-10 block w-full rounded-lg border-gray-300 bg-white focus:border-primary focus:ring-primary shadow-sm"
                placeholder="Password">
            
            <!-- Tombol Toggle Show/Hide Password -->
            <button type="button" @click="showPassword = !showPassword" 
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-primary transition-colors focus:outline-none">
                
                <!-- Ikon Mata Terbuka (Muncul saat password disembunyikan) -->
                <svg x-show="!showPassword" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>

                <!-- Ikon Mata Tertutup (Muncul saat password diperlihatkan) -->
                <svg x-show="showPassword" x-cloak class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                </svg>
            </button>
            
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Tambahan: Lupa Password & Remember Me -->
        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary focus:ring-primary" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-primary hover:underline" href="{{ route('password.request') }}">
                    Lupa Password?
                </a>
            @endif
        </div>

        <!-- Tombol Login -->
        <button 
class="w-full flex justify-center py-3 px-4 
border border-[#004D40] 
rounded-lg shadow-sm 
text-sm font-bold uppercase tracking-widest 
text-black 
bg-white 
hover:bg-[#004D40] hover:border-[#004D40] hover:text-white
focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#004D40] 
transition duration-150 ease-in-out">
    MASUK
</button>

    
    </form>
</x-guest-layout>