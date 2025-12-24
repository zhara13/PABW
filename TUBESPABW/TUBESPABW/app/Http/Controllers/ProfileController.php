<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        // 1. Validasi Data yang masuk
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Rule::unique memastikan email tidak dipakai pengguna lain, kecuali pengguna ini sendiri
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::user()->id)],
        ]);

        // 2. Update Data Pengguna (Database)
        $user = Auth::user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        // 3. Redirect ke halaman Pengaturan dengan pesan sukses
        return redirect()->route('pengaturan')->with('status', 'profile-updated');
    }
}