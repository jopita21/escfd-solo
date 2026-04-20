<?php

namespace App\Http\Controllers\Admin;

use App\Models\Submission;
use App\Models\Speaker;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class SubmissionManagementController extends Controller
{
    // Pastikan hanya Admin yang bisa mengakses ini (Middleware: 'role:admin')

    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $submissions = Submission::with(['user', 'package'])->orderBy('date')->get();
        return view('admin.submissions.index', compact('submissions'));
        $submissions = Submission::with(['package', 'user'])
                            ->orderBy('created_at', 'desc')
                            ->get();
        return view('admin.submissions.index', compact('submissions'));
    }

    public function edit(Submission $submission)
    {
        $speakers = Speaker::where('level', $submission->student_level)->get();
        return view('admin.submissions.edit', compact('submission', 'speakers'));
    }

    public function update(Request $request, string $id)
{
    $submission = Submission::findOrFail($id);

    $request->validate([
        'status' => 'required|in:pending,admin_approved,rejected',
    ]);

    $submission->update([
        'status' => $request->status,
    ]);

    return redirect()->route('admin.submissions.index')
                     ->with('success', 'Status permohonan berhasil diperbarui.');
}
public function downloadLaporan(Request $request) {
    $data = Submission::whereBetween('date', [$request->start, $request->end])->get();
    $pdf = Pdf::loadView('admin.reports.pdf', compact('data'));
    return $pdf->download('Laporan_SIPERPOS.pdf');
}
public function print($id)
{
    $submission = \App\Models\Submission::findOrFail($id);
    $pdf = Pdf::loadView('admin.submissions.letter_pdf', compact('submission'));
    return $pdf->stream('Surat_Izin_Admin.pdf');
}

public function destroy($id)
    {
        // 1. Cari data berdasarkan ID
        $submission = \App\Models\Submission::findOrFail($id);

        // 2. (Opsional) Hapus file fisik (KTP & Surat) agar storage tidak penuh
        if ($submission->ktp && \Illuminate\Support\Facades\Storage::disk('public')->exists($submission->ktp)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($submission->ktp);
        }

        // Cek apakah kolomnya bernama 'surat' atau 'permission_letter' di database Anda
        $fileSurat = $submission->surat ?? $submission->permission_letter;
        if ($fileSurat && \Illuminate\Support\Facades\Storage::disk('public')->exists($fileSurat)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($fileSurat);
        }

        // 3. Hapus data dari database
        $submission->delete();

        // 4. Redirect kembali dengan pesan sukses
        return redirect()->route('admin.submissions.index')
            ->with('success', 'Data permohonan berhasil dihapus.');
    }
}
