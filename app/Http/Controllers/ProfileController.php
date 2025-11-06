<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; 
use Illuminate\View\View;
use Illuminate\Support\Str; 

class ProfileController extends Controller
{
    /**
     * Menampilkan form edit profil (hanya foto).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update HANYA foto profil pengguna.
     * Menerima data Base64 dari Cropper.js
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Validasi input Base64 (jika ada)
        $request->validate([
            'image_base64' => 'nullable|string', 
        ]);

        // --- LOGIKA UPLOAD FOTO BARU (DARI BASE64) ---
        if ($request->filled('image_base64')) {
            
            // 1. Hapus foto lama (jika ada)
            if ($user->profile_picture_path) {
                Storage::disk('public')->delete($user->profile_picture_path);
            }

            // 2. Decode Base64
            $data = $request->input('image_base64');
            @list($type, $data) = explode(';', $data);
            @list(, $data)      = explode(',', $data);
            $imageData = base64_decode($data);

            // 3. Buat nama file unik
            $filename = 'profile-photos/' . $user->id . '_' . Str::random(10) . '.png';

            // 4. Simpan file baru ke 'storage/app/public/profile-photos'
            Storage::disk('public')->put($filename, $imageData);
            
            // 5. Simpan path baru ke database
            $user->profile_picture_path = $filename;
        }
        // --- AKHIR LOGIKA ---

        $user->save();

        // KOREKSI UTAMA: Redirect ke guest.index dengan pesan sukses
        return Redirect::route('guest.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Hapus juga foto profil saat hapus akun
        if ($user->profile_picture_path) {
            Storage::disk('public')->delete($user->profile_picture_path);
        }
        
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}