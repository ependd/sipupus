<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Pastikan ini ada


class StudentController extends Controller
{
    public function index(Request $request)
{
    $query = Student::query();

    // Filter berdasarkan kelas (jika dipilih)
    if ($request->filled('kelas')) {
        $query->where('kelas', $request->kelas);
    }

    // Filter berdasarkan status, default ke 'Aktif'
    $status = $request->get('status', 'Aktif'); // default
    if ($status !== '') {
        $query->where('status', $status);
    }

    $student = $query->get();

    return view('student.index', compact('student', 'status'));
}


    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nis' => 'required|numeric|digits_between:1,10|unique:students,nis',
            'nama' => 'required|string|max:30',
            'kelas' => 'required|string|max:7',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp' => 'required|numeric|digits_between:1,16',
            'email' => 'required|email|max:50|unique:students,email',
            'status' => 'required|in:Aktif,Lulus',
            'alamat' => 'required|string|max:255',
        ]);

        // Ubah nama ke format Propercase
        $validatedData['nama'] = ucwords(strtolower($validatedData['nama']));

        Student::create($validatedData);

        return redirect()->route('student.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function show(string $nis)
    {
        $student = Student::findOrFail($nis);
        return view('student.detail', compact('student'));
    }

    public function edit(string $nis)
    {
        $student = Student::findOrFail($nis);
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, string $nis)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:30',
            'kelas' => 'required|string|max:7',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telp' => 'required|numeric|digits_between:1,16',
            'status' => 'required|in:Aktif,Lulus',
            'alamat' => 'required|string|max:255',
        ]);

        $validatedData['nama'] = ucwords(strtolower($validatedData['nama']));

        $student = Student::findOrFail($nis);
        $student->update($validatedData);

        return redirect()->route('student.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(string $nis)
    {
        $student = Student::findOrFail($nis);
        $student->delete();

        return redirect()->route('student.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    public function printCard($nis)
    {
    $member = Student::where('nis', $nis)->firstOrFail();

    // --- LOGIKA PENENTUAN LABEL UNIT/JABATAN ---
    $unitJabatan = $member->kelas;
    // Cek apakah kelas adalah 7A-7K, 8A-8K, atau 9A-9K
    if (preg_match('/^[789][A-K]$/i', trim($member->kelas))) {
        $unitJabatan = 'Siswa';
    }
    // -------------------------------------------
    
    $qr_content = $member->nis;
    $qrcode = QrCode::size(150)->generate($qr_content); 

    // Kirim label yang sudah dimodifikasi ke view
    return view('members.card_print', compact('member', 'qrcode', 'unitJabatan')); 
    }

    public function massDestroy(Request $request)
    {
    $selectedNis = $request->input('selected_members');

    if (empty($selectedNis)) {
        return redirect()->route('student.index')->with('error', 'Tidak ada member yang dipilih untuk dihapus.');
    }

    // Hapus semua member yang NIS/NIP-nya ada di array
    Student::whereIn('nis', $selectedNis)->delete();

    return redirect()->route('student.index')->with('success', count($selectedNis) . ' data member berhasil dihapus.');
    }

    public function printMassCard(Request $request)
    {
    $selectedNis = $request->input('nis'); 

    if (empty($selectedNis)) {
        return redirect()->route('student.index')->with('error', 'Tidak ada member yang dipilih untuk dicetak.');
    }

    $members = Student::whereIn('nis', $selectedNis)
                      ->where('status', 'Aktif')
                      ->get();

    $cards = [];

    foreach ($members as $member) {
        // --- LOGIKA PENENTUAN LABEL UNIT/JABATAN ---
        $unitJabatan = $member->kelas;
        if (preg_match('/^[789][A-K]$/i', trim($member->kelas))) {
            $unitJabatan = 'Siswa';
        }
        // -------------------------------------------
        
        $qr_content = $member->nis; 
        $qrcode = QrCode::size(100)->generate($qr_content); 

        $cards[] = [
            'member' => $member,
            'qrcode' => $qrcode,
            'unitJabatan' => $unitJabatan, // Tambahkan variabel baru ke array
        ];
    }

    return view('members.card_print_mass', compact('cards'));
    }
}
