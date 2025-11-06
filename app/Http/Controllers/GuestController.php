<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest; 
use App\Models\Student; 

class GuestController extends Controller
{
    /**
     * Display a listing of the resource (Daftar Kunjungan Buku Tamu).
     */
    public function index(Request $request)
    {
        $query = Guest::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $guest = $query->latest('tanggal')->latest('jam')->get(); 

        return view('guest.index', compact('guest'));
    }

    /**
     * Tampilkan form untuk membuat resource baru.
     */
    public function create()
    {
        return view('guest.create');
    }

     // --- Method Index dan Create dihilangkan untuk fokus pada Store dan GetMember ---
    
    /**
     * Simpan resource yang baru dibuat di storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $rules = [
            'nama' => 'required|string|max:100',
            'kelas' => 'required|string|max:50', 
            
            // KOREKSI VALIDASI: Memasukkan semua status yang mungkin
            'status' => 'required|in:Member,Umum,Tamu,Siswa', 
        ];
        
        // Aturan khusus untuk NIS/NIP
        $validMemberStatus = ['Member', 'Siswa']; 
        $isMember = in_array($request->status, $validMemberStatus);

        if ($isMember) {
            $rules['nis'] = 'required|string|max:15'; 
        } else {
            // Jika Tamu/Umum, NIS/NIP harus null
            $request->merge(['nis' => null]);
        }
        
        // --- Pembersihan dan Formatting Nama (Server-Side) ---
        $name = $request->input('nama');
        $cleanedName = preg_replace('/[^a-zA-Z\s.,]/', '', $name);
        $formattedName = ucwords(strtolower($cleanedName));
        $request->merge(['nama' => $formattedName]);
        
        // --- Akhir Pembersihan ---

        $validatedData = $request->validate($rules);
        
        // 2. KUNCI UTAMA: Ambil Waktu dan Tanggal dari SERVER saat ini
        $validatedData['tanggal'] = now()->toDateString();
        $validatedData['jam'] = now()->toTimeString('minute');

        // 3. Simpan Data
        Guest::create($validatedData);
        
        // 4. Redirect dan Tampilkan Pesan Sukses
        return redirect()->route('guest.create')->with('success', $validatedData['nama'] . ' berhasil check-in. Siap untuk scan berikutnya!');
    }
    
    //------------------------------------------------------------------
    
    /**
     * AJAX Endpoint untuk Auto-Fill NIS/NIP (getMember).
     */
    public function getMember(Request $request)
    {
        $identityCode = $request->input('identity_code');
        
        $member = Student::where('nis', $identityCode) 
                      ->where('status', 'Aktif') 
                      ->first();

        if (!$member) {
            return response()->json(['status' => 'error']); // Memicu Manual Mode di JS
        }
        
        // Jika ditemukan: Format nama dan tentukan Unit/Jabatan
        $formattedName = ucwords(strtolower($member->nama));
        $kelasValue = trim($member->kelas);
        
        if (preg_match('/^[789][A-K]$/i', $kelasValue)) {
            $unitJabatan = 'Member'; // Status Member untuk Siswa Kelas
        } else {
            $unitJabatan = $kelasValue; // Guru/Staf TU
        }

        // Mengembalikan data ke AJAX
        return response()->json([
            'status' => 'success',
            'nama' => $formattedName,
            'unit_jabatan' => $unitJabatan, 
            'role' => 'Member', // Status Member Otomatis
            'nis' => $identityCode, 
        ]);
    }

    //------------------------------------------------------------------
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $log = Guest::findOrFail($id);
            $log->delete();
            return redirect()->route('guest.index')->with('success', 'Log kunjungan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('guest.index')->with('error', 'Gagal menghapus log kunjungan.');
        }
    }
}