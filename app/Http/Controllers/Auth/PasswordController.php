<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Whatsapp;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil admin.
     */
    public function edit(Request $request): View
    {
        // Ambil token fonnte dari database, jika tidak ada kembalikan string kosong
        $fonnteToken = Whatsapp::where('key', 'fonnte_token')->value('value') ?? '';

        return view('profile.edit', [
            'user' => $request->user(),
            'fonnteToken' => $fonnteToken,
        ]);
    }

    /**
     * Update profil (Nama / Email / Username).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Hapus akun (Opsional, bawaan Breeze, bisa dibiarkan saja).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * UPDATE TOKEN FONNTE WA
     */
    public function updateFonnte(Request $request): RedirectResponse
    {
        $request->validate([
            'fonnte_token' => ['required', 'string'],
        ]);

        Whatsapp::updateOrCreate(
            ['key' => 'fonnte_token'],
            ['value' => $request->fonnte_token]
        );

        return Redirect::route('profile.edit')->with('status', 'fonnte-updated');
    }
}