<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 border-b border-blue-700 shadow-lg -m-4 p-6 sm:px-10 mb-8 rounded-b-3xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 transform translate-x-10 -translate-y-10">
                <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 9l2.5-1.25L12 8.5l-2.5 1.25L12 11zm0 2.5l-5-2.5-5 2.5L12 22l10-8.5-5-2.5-5 2.5z"/></svg>
            </div>
            <div class="flex justify-between items-center relative z-10">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 shadow-inner">
                        <img src="{{ asset('images/logo-dishub.png') }}" alt="Logo Dishub" class="w-12 h-12 object-contain drop-shadow-md">
                    </div>
                    <div>
                        <h2 class="font-bold text-2xl text-white leading-tight tracking-wide">
                            Dashboard Admin
                        </h2>
                        <p class="text-blue-200 text-sm font-medium">
                            Kelola Pengajuan Sosialisasi & Edukasi
                        </p>
                    </div>
                </div>
                <div class="hidden md:flex items-center px-4 py-2 bg-blue-950/50 rounded-lg border border-blue-700/50 text-blue-100 text-sm backdrop-blur-sm">
                    <svg class="w-4 h-4 mr-2 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm flex justify-between items-center animate-fade-in-down" role="alert">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="font-bold">Sukses!</p>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="text-green-700 hover:text-green-900" onclick="this.parentElement.remove()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center hover:shadow-md transition group">
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Total Masuk</div>
                        <div class="text-3xl font-extrabold text-gray-800 group-hover:text-blue-600 transition">{{ $submissions->count() }}</div>
                    </div>
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center hover:shadow-md transition group">
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Perlu Verifikasi</div>
                        <div class="text-3xl font-extrabold text-gray-800 group-hover:text-yellow-600 transition">
                            {{ $submissions->whereIn('status', ['pending', 'menunggu'])->count() }}
                        </div>
                    </div>
                    <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center hover:shadow-md transition group">
                    <div>
                        <div class="text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Siap Jalan</div>
                        <div class="text-3xl font-extrabold text-gray-800 group-hover:text-green-600 transition">
                            {{ $submissions->filter(fn($s) => str_contains(strtolower($s->status), 'approved') || str_contains(strtolower($s->status), 'setuju') || str_contains(strtolower($s->status), 'paid'))->count() }}
                        </div>
                    </div>
                    <div class="p-3 bg-green-50 text-green-600 rounded-xl group-hover:scale-110 transition">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden min-h-[500px] flex flex-col">

                <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center bg-gray-50/50 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="p-1.5 bg-blue-100 rounded-lg text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Daftar Permohonan</h3>
                            <p class="text-xs text-gray-500">Kelola semua data masuk dari pemohon.</p>
                        </div>
                    </div>
                </div>

                <div class="flex-grow overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider font-bold border-b border-gray-100">
                                <th class="px-6 py-4">Waktu Kegiatan</th>
                                <th class="px-6 py-4">Instansi / Pemohon</th>
                                <th class="px-6 py-4">Detail Paket</th>
                                <th class="px-6 py-4 text-center">Dokumen</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($submissions as $submission)
                                <tr class="hover:bg-blue-50/30 transition duration-150 group">

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($submission->activity_date ?? $submission->date)->translatedFormat('d M Y') }} <br>
                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($submission->activity_time ?? $submission->session ?? '08:00')->format('H:i') }} WIB</span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $submission->applicant_name }}</div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $submission->institution_name ?? 'Perorangan' }}
                                            <span class="text-gray-300 mx-1">|</span>
                                            <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">
                                                {{ $submission->student_count ?? $submission->participant_count ?? 0 }} Peserta
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $pkgId = $submission->package_id;
                                            $pkgName = 'Paket Umum';
                                            if($pkgId == 1) $pkgName = 'Bus Tingkat';
                                            if($pkgId == 2) $pkgName = 'Mayapada';

                                            // Fallback jika pakai string
                                            if(!empty($submission->package_type)) $pkgName = $submission->package_type;

                                            $count = $submission->student_count ?? 0;
                                            $loc = ($count >= 100) ? "Lingkungan Sekolah" : $submission->location;
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600 mb-1">
                                            {{ $pkgName }}
                                        </span>
                                        <div class="text-xs text-gray-400 flex items-center">
                                            {{ Str::limit($loc ?? '-', 20) }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-center relative z-10">
                                        <div class="flex flex-col gap-2 items-center">

                                            @php
                                                $fileKtp = $submission->ktp_path ?? $submission->ktp;
                                                $fileSurat = $submission->surat_permohonan_path ?? $submission->surat ?? $submission->permission_letter;
                                            @endphp

                                            @if(!empty($fileKtp))
                                                <a href="{{ asset('storage/' . $fileKtp) }}" target="_blank" class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-200 bg-blue-50 px-3 py-1.5 rounded-lg transition w-full justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                                    Lihat KTP
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 italic bg-gray-50 px-2 py-1 rounded border border-gray-100 w-full text-center">
                                                    - No KTP -
                                                </span>
                                            @endif

                                            @if(!empty($fileSurat))
                                                <a href="{{ asset('storage/' . $fileSurat) }}" target="_blank" class="flex items-center gap-1 text-xs font-bold text-purple-600 hover:text-white hover:bg-purple-600 border border-purple-200 bg-purple-50 px-3 py-1.5 rounded-lg transition w-full justify-center shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    Lihat Surat
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400 italic bg-gray-50 px-2 py-1 rounded border border-gray-100 w-full text-center">
                                                    - No Surat -
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $st = strtolower(trim($submission->status));
                                            $isApproved = str_contains($st, 'approved') || str_contains($st, 'setuju') || str_contains($st, 'paid');
                                        @endphp

                                        @if($st == 'pending' || $st == 'menunggu')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">Perlu Verifikasi</span>
                                        @elseif($isApproved)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">Disetujui</span>
                                        @elseif(str_contains($st, 'reject') || str_contains($st, 'tolak'))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">Ditolak</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700">{{ $submission->status }}</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">

                                            @if($isApproved)
                                                <a href="{{ route('admin.submissions.print', $submission->id) }}" target="_blank" class="w-8 h-8 flex items-center justify-center bg-purple-600 hover:bg-purple-700 text-white rounded-lg shadow transition" title="Cetak Izin">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                </a>
                                            @else
                                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-300 rounded-lg cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg></span>
                                            @endif

                                            <a href="{{ route('admin.submissions.edit', $submission->id) }}" class="w-8 h-8 flex items-center justify-center bg-blue-900 hover:bg-blue-800 text-white rounded-lg shadow transition" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>

                                            <form action="{{ route('admin.submissions.destroy', $submission->id) }}" method="POST" onsubmit="return confirm('Hapus data?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-lg shadow transition" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center text-gray-500">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
