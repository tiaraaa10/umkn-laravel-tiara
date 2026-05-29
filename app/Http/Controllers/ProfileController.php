<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
  public function update(Request $request): RedirectResponse
{
    $user = $request->user();

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email'],
        'username' => ['nullable', 'string', 'max:255'],
        'no_hp' => ['nullable', 'string', 'max:20'],
        'alamat' => ['nullable', 'string'],
        'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png'],
        'password' => ['nullable', 'confirmed', 'min:5'],
    ]);

    // FOTO
    if ($request->hasFile('foto')) {
        $foto = $request->file('foto');
        $namaFoto = time().'.'.$foto->getClientOriginalExtension();
        $foto->move(public_path('images/profile'), $namaFoto);
        $user->foto = 'images/profile/'.$namaFoto;
    }

    // FIX DATABASE KAMU (nama & hp)
    $user->nama = $request->name;
    $user->email = $request->email;
    $user->username = $request->username;
    $user->hp = $request->no_hp;
    $user->alamat = $request->alamat;

    if ($request->password) {
        $user->password = \Hash::make($request->password);
    }

    $user->save();

    // 🔥 FIX: langsung balik ke profile (tidak stuck)
return redirect('/my-profile')
    ->with('success', 'Profile berhasil diperbarui');
}
    /**
     * Delete the user's account.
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
}
