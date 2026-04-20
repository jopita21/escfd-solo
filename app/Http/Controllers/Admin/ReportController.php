<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Dapat diakses oleh Admin dan Pimpinan
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|pimpinan']);
    }

    /**
     * Menampilkan laporan target tahunan (2000 Siswa).
     */
       public function targetReport()
    {
        $target = 2000;
        $currentYear = now()->year;

        // 1. Hitung total siswa yang sudah disetujui (tahun berjalan)
        $siswa_realisasi = Submission::whereYear('date', $currentYear)
            ->whereIn('status', ['admin_approved', 'pimpinan_approved'])
            ->sum('student_count');

        // 2. Hitung Persentase Progres
        $progress_percentage = ($siswa_realisasi > 0) ? ($siswa_realisasi / $target) * 100 : 0;

        // 3. Data Bulanan untuk Kolaborasi
        $monthly_data = Submission::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(student_count) as total_siswa')
            )
            ->whereYear('date', $currentYear)
            ->whereIn('status', ['admin_approved', 'pimpinan_approved'])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.reports.target', compact(
            'target',
            'siswa_realisasi',
            'progress_percentage',
            'monthly_data'
        ));
    }
   // app/Http/Controllers/ReportController.php

    public function downloadLaporan(Request $request)
    {
        $tahunSekarang = now()->year;

        // Pastikan status ini sesuai dengan data yang ada di database
        // Jika data 700 tersebut masih berstatus 'pending' atau 'admin_approved',
        // maka status di bawah ini harus disesuaikan atau dihapus filternya.
        $submissions = Submission::whereYear('date', $tahunSekarang)
            ->get();

        $siswa_realisasi = $submissions->sum('student_count');
        $target = 2000;
        $progress_percentage = $target > 0 ? ($siswa_realisasi / $target) * 100 : 0;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', compact(
            'submissions',
            'siswa_realisasi',
            'target',
            'progress_percentage'
        ));

        return $pdf->download('Laporan-SIPERPOS.pdf');
    }
}
