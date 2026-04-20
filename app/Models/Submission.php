<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BAGIAN INI (FILLABLE) ---
    protected $fillable = [
    'user_id', 'package_id', 'date', 'session', 'applicant_name',
    'student_count', 'student_level', 'location', // <--- Pastikan ini ada
    'status', 'total_price', 'payment_status',
    'ktp_path', 'surat_permohonan_path'
];
    // ---------------------------------------

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Package
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function store(Request $request)
{
    // 1. Validasi Input Dasar
    $request->validate([
        'applicant_name' => 'required|string|max:255',
        'date' => 'required|date|after:today',
        'session' => 'required',
        'package_id' => 'required|exists:packages,id',
        'ktp' => 'required|image|max:2048',
        'surat' => 'required|mimes:pdf,jpg,png|max:2048',
    ]);

    // 2. LOGIKA ANTI-BENTROK (Sangat Penting)
    $isExists = Submission::where('date', $request->date)
                ->where('session', $request->session)
                ->whereIn('status', ['pending', 'admin_approved', 'pimpinan_approved'])
                ->exists();

    if ($isExists) {
        return back()->withErrors(['session' => 'Maaf, jadwal pada tanggal dan sesi tersebut sudah dipesan oleh instansi lain.'])->withInput();
    }

    // 3. Proses Simpan File
    $ktpPath = $request->file('ktp')->store('dokumen/ktp', 'public');
    $suratPath = $request->file('surat')->store('dokumen/surat', 'public');

    // 4. Hitung Harga dari Paket
    $package = Package::findOrFail($request->package_id);

    // 5. Simpan ke Database
    Submission::create([
        'user_id' => Auth::id(),
        'package_id' => $request->package_id,
        'date' => $request->date,
        'session' => $request->session,
        'applicant_name' => $request->applicant_name,
        'student_count' => $request->student_count,
        'student_level' => $request->student_level,
        'location' => $request->location,
        'status' => 'pending',
        'total_price' => $package->price,
        'payment_status' => 'unpaid',
        'ktp_path' => $ktpPath,
        'surat_permohonan_path' => $suratPath,
    ]);

    return redirect()->route('submissions.index')->with('success', 'Permohonan SIPERPOS berhasil dikirim!');
}
}
