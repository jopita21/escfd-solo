<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kinerja SIPERPOS</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #00468C; padding-bottom: 10px; margin-bottom: 20px; }
        .title { color: #00468C; font-size: 18px; font-weight: bold; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 11px; }
        th { background-color: #f2f2f2; }
        .summary { margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Dinas Perhubungan Kota Surakarta</div>
        <div style="font-size: 14px;">Laporan Realisasi Kinerja SIPERPOS Tahun {{ now()->year }}</div>
    </div>

    <div class="summary">
        <p>Total Realisasi: <strong>{{ number_format($siswa_realisasi) }}</strong> / {{ number_format($target) }} Siswa</p>
        <p>Persentase Capaian: <strong>{{ number_format($progress_percentage, 1) }}%</strong></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Instansi / Sekolah</th>
                <th>Paket Layanan</th>
                <th>Jumlah Siswa</th>
                <th>Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $index => $data)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($data->date)->format('d/m/Y') }}</td>
                <td>{{ $data->applicant_name }}</td>
                <td>{{ $data->package->name ?? '-' }}</td>
                <td>{{ $data->student_count }}</td>
                <td>{{ number_format($data->total_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
