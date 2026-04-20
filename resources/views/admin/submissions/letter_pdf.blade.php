<!DOCTYPE html>
<html>
<head>
    <title>Surat Izin - {{ $submission->applicant_name }}</title>
    <style>
        /* Optimasi Satu Lembar */
        @page { margin: 1cm 2cm; }
        body { font-family: Arial, sans-serif; font-size: 11pt; line-height: 1.3; color: #000; }
        
        /* Kop Surat */
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px; }
        .header h3 { margin: 0; font-size: 14pt; font-weight: normal; }
        .header h2 { margin: 0; font-size: 16pt; font-weight: bold; }
        .header p { margin: 0; font-size: 10pt; }

        /* Judul Surat */
        .title-section { text-align: center; margin-bottom: 20px; }
        .title-section h4 { text-decoration: underline; text-transform: uppercase; margin: 0; font-size: 12pt; }
        .title-section p { margin: 2px 0 0 0; }

        /* Tabel Data */
        .content-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .content-table td { vertical-align: top; padding: 3px 0; }
        .label-col { width: 32%; }
        .sep-col { width: 2%; }

        /* Footer / TTD */
        .footer { margin-top: 30px; width: 100%; }
        .ttd-box { width: 45%; text-align: center; float: right; }
        .ttd-space { height: 70px; }
    </style>
</head>
<body>

    @php
        // SETTING BAHASA & LOGIKA HITUNG
        \Carbon\Carbon::setLocale('id');

        // 1. Tentukan Nama Paket & Kapasitas
        $pkgId = $submission->package_id;
        $count = $submission->student_count ?? 0;
        $capacity = 1000; // Default aman
        $pkgName = $submission->package_type ?? 'Paket Umum';

        if($pkgId == 1) { 
            $pkgName = 'Bus Tingkat Werkudara'; 
            $capacity = 40; 
        } elseif($pkgId == 2) { 
            $pkgName = 'AKW (Angkutan Kawasan Wisata)'; 
            $capacity = 50; 
        } elseif($pkgId == 3) { 
            $pkgName = 'Bus Mayapada'; 
            $capacity = 60; 
        }

        // 2. Hitung Jumlah Unit (Reverse Calculation)
        // ceil(100 / 40) = 3 Unit
        $unitsNeeded = ($count > 0) ? ceil($count / $capacity) : 1;

        // 3. Logika Lokasi
        $lokasiFinal = ($count >= 100) ? 'Lingkungan Sekolah / Instansi Pemohon' : $submission->location;
    @endphp

    <div class="header">
        <h3>PEMERINTAH KOTA SURAKARTA</h3>
        <h2>DINAS PERHUBUNGAN</h2>
        <p>Jl. Menteri Supeno No. 7, Manahan, Kota Surakarta 57139</p>
    </div>

    <div class="title-section">
        <h4>SURAT IZIN SOSIALISASI & EDUKASI</h4>
        <p>Nomor: 551.2/{{ str_pad($submission->id, 3, '0', STR_PAD_LEFT) }}/SIP/{{ date('Y') }}</p>
    </div>

    <div class="main-content">
        <p style="margin-bottom: 10px; text-align: justify;">
            Dasar: Permohonan Izin Kegiatan yang diajukan oleh Saudara/i <strong>{{ $submission->applicant_name }}</strong> 
            pada tanggal {{ \Carbon\Carbon::parse($submission->created_at)->translatedFormat('d F Y') }}.
        </p>
        
        <p>Kepala Dinas Perhubungan Kota Surakarta, dengan ini memberikan <strong>IZIN</strong> kepada:</p>
        
        <table class="content-table">
            <tr>
                <td class="label-col">Nama Penanggung Jawab</td>
                <td class="sep-col">:</td>
                <td>{{ $submission->applicant_name }}</td>
            </tr>
            <tr>
                <td>Instansi / Sekolah</td>
                <td>:</td>
                <td>{{ $submission->institution_name ?? 'Umum / Perorangan' }}</td>
            </tr>
        </table>

        <p>Untuk melaksanakan kegiatan Sosialisasi & Edukasi Perhubungan dengan rincian:</p>
        
        <table class="content-table">
            <tr>
                <td class="label-col">Jenis Armada</td>
                <td class="sep-col">:</td>
                <td><strong>{{ $pkgName }}</strong></td>
            </tr>
            <tr>
                <td>Jumlah Peserta</td>
                <td>:</td>
                <td>± {{ $count }} Orang (Estimasi: {{ $unitsNeeded }} Unit Armada)</td>
            </tr>
            <tr>
                <td>Lokasi / Tempat</td>
                <td>:</td>
                <td>{{ $lokasiFinal }}</td>
            </tr>
            <tr>
                <td>Hari, Tanggal</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($submission->activity_date ?? $submission->date)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td>Waktu</td>
                <td>:</td>
                <td>Pukul {{ \Carbon\Carbon::parse($submission->activity_time ?? $submission->session)->format('H:i') }} WIB - Selesai</td>
            </tr>
            @if($submission->speaker)
            <tr>
                <td>Pembicara</td>
                <td>:</td>
                <td>{{ $submission->speaker }}</td>
            </tr>
            @endif
        </table>

        <div style="margin-top: 10px;">
            <strong>Ketentuan:</strong>
            <ol style="margin-top: 5px; padding-left: 20px;">
                <li>Wajib menjaga keamanan, ketertiban, dan kebersihan lokasi kegiatan.</li>
                <li>Mematuhi protokol keselamatan dan arahan petugas Dinas Perhubungan.</li>
                <li>Segala kerusakan sarana prasarana akibat kegiatan menjadi tanggung jawab pemohon.</li>
                <li>Surat izin ini tidak dapat dipindahtangankan kepada pihak lain.</li>
            </ol>
        </div>

        <p style="margin-top: 10px;">Demikian surat izin ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <div class="ttd-box">
            <p>Surakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p><strong>Kepala Bidang Lalu lintas</strong></p>
            <div class="ttd-space">
                </div>
            <p style="text-decoration: underline; font-weight: bold;">TAUFIQ MUHAMMAD, S.Si, M.T.</p>
            <p>NIP. 19700101 199003 1 001</p>
        </div>
    </div>

</body>
</html\>