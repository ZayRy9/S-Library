<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Pustakawan; // ✅ Panggil model Pustakawan

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'], 
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // 1. Cari data pustakawan berdasarkan email yang diinput di form
        $pustakawan = Pustakawan::where('email', $this->email)->first();

        // 2. Cek apakah: (A) Pustakawan ditemukan, (B) Pustakawan itu punya akun User, (C) Passwordnya cocok
        if ($pustakawan && $pustakawan->user && Hash::check($this->password, $pustakawan->user->password)) {
            
            // 3. Jika valid valid, paksa login menggunakan akun User tersebut!
            Auth::login($pustakawan->user, $this->boolean('remember'));
            
            RateLimiter::clear($this->throttleKey());
            return;
        }

        // 4. Jika email/password salah, tolak!
        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [ 
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        // Gunakan email sebagai patokan limit login (anti-spam)
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip()); 
    }
}