<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\Submission;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index()
    {
        // Ambil data permohonan milik user yang sedang login saja
        // Diurutkan dari yang terbaru
        $submissions = Submission::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        // Tampilkan ke view 'submissions.index'
        return view('submissions.index', compact('submissions'));
    }

    public function create()
    {

        $packages = Package::all();
        return view('submissions.create', compact('packages'));
    }

    public function store(Request $request)
    {
    // 1. Validasi Input
    $request->validate([
        'applicant_name' => 'required|string|max:255',
        'date'           => 'required|date|after:today',
        'session'        => 'required',
        'package_id'     => 'required',
        'ktp'            => 'required|image|max:2048',
        'surat'          => 'required|mimes:pdf,jpg,png|max:2048',
        'student_count'  => 'required|integer|min:1',
        'student_level'  => 'required|string',
        'location'       => 'required|string',
    ]);

    // 2. LOGIKA HITUNG HARGA & JUMLAH ARMADA (SESUAI DATABASE)
    $count = $request->student_count;
    $paket = $request->package_id;
    
    $capacity = 1; 
    $basePrice = 0;

    // Cek Paket Berdasarkan ID Database
    if ($paket == '1') { 
        // ID 1: Bus Tingkat Werkudara
        $capacity = 40; 
        $basePrice = 1000000; 
    } elseif ($paket == '2') { 
        // ID 2: AKW
        $capacity = 50; 
        $basePrice = 525000; 
    } elseif ($paket == '3') { 
        // ID 3: Bus Mayapada
        $capacity = 60; 
        $basePrice = 1000000; 
    }

    // Rumus: Jumlah Siswa dibagi Kapasitas, dibulatkan ke atas
    // Contoh AKW: 80 siswa / 50 = 1.6 -> Dibulatkan jadi 2 Paket AKW
    $packagesNeeded = ceil($count / $capacity); 
    
    // Total Harga
    $totalPrice = $packagesNeeded * $basePrice;

    // 3. Cek Bentrok
    $bentrok = Submission::where('date', $request->date)
                ->where('session', $request->session)
                ->whereIn('status', ['pending', 'admin_approved', 'pimpinan_approved', 'paid'])
                ->exists();

    if ($bentrok) {
        return back()->withErrors(['session' => 'Jadwal penuh.'])->withInput();
    }

    // 4. Upload File
    $ktpPath = $request->file('ktp')->store('dokumen/ktp', 'public');
    $suratPath = $request->file('surat')->store('dokumen/surat', 'public');

    // 5. Simpan
    Submission::create([
        'user_id'               => Auth::id(),
        'package_id'            => $request->package_id,
        'date'                  => $request->date,
        'session'               => $request->session,
        'applicant_name'        => $request->applicant_name,
        'student_count'         => $request->student_count,
        'student_level'         => $request->student_level,
        'location'              => $request->location,
        'speaker'               => $request->speaker,
        'status'                => 'pending',
        'total_price'           => $totalPrice, 
        'payment_status'        => 'unpaid',
        'ktp_path'              => $ktpPath,
        'surat_permohonan_path' => $suratPath,
    ]);

    return redirect()->route('submissions.index')->with('success', 'Permohonan berhasil! Total estimasi biaya: Rp ' . number_format($totalPrice, 0, ',', '.'));
    }
    public function downloadApproval(Submission $submission)
    {
        // Pastikan hanya pemilik atau Admin yang bisa mengunduh
        if (auth()->user()->id !== $submission->user_id && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        // Pastikan status sudah 'pimpinan_approved' atau 'admin_approved'
        if ($submission->status !== 'pimpinan_approved' && $submission->status !== 'admin_approved') {
            return back()->with('error', 'Surat Izin belum disetujui.');
        }

        // Data yang akan dilewatkan ke template PDF
        $data = [
            'submission' => $submission,
            'date' => now()->format('d M Y'),
            'pimpinan_name' => 'Dr. Budi Santoso, M.Pd.', // Data statis/dinamis dari tabel pimpinan
        ];

        $pdf = PDF::loadView('pdf.approval_letter', $data);

        // Nama file PDF
        $filename = 'Surat_Izin_Sosialisasi_' . $submission->id . '.pdf';

        return $pdf->download($filename);
    }

    public function printLetter($id)
    {
        // 1. Cari data submission berdasarkan ID
        // Penting: Tambahkan where('user_id', Auth::id()) agar user tidak bisa cetak punya orang lain
        $submission = Submission::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // 2. Load View PDF (Kita pakai view yang sama dengan admin)
        // Pastikan file view ini ada di: resources/views/admin/submissions/letter_pdf.blade.php
        $pdf = Pdf::loadView('admin.submissions.letter_pdf', compact('submission'));

        // 3. Atur Ukuran Kertas
        $pdf->setPaper('A4', 'portrait');

        // 4. Tampilkan PDF di browser
        return $pdf->stream('Surat_Izin_' . $submission->applicant_name . '.pdf');
    }
}
