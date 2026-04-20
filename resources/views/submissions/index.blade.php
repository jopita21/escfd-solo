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
                            Dashboard Pemohon
                        </h2>
                        <p class="text-blue-200 text-sm font-medium">Pantau status & riwayat permohonan Anda.</p>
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

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden min-h-[500px] flex flex-col">

                <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center bg-gray-50/50 gap-4">
                    <div class="flex items-center gap-3">
                        <div class="p-1.5 bg-blue-100 rounded-lg text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">Riwayat Pengajuan</h3>
                            <p class="text-xs text-gray-500">Daftar semua permohonan yang pernah Anda buat.</p>
                        </div>
                    </div>

                    <a href="{{ route('submissions.create') }}" class="group flex items-center justify-center px-5 py-2.5 bg-blue-900 text-white text-sm font-bold rounded-xl shadow hover:bg-blue-800 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        AJUKAN PERMOHONAN
                    </a>
                </div>

                <div class="flex-grow overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white text-gray-400 text-xs uppercase tracking-wider font-bold border-b border-gray-100">
                                <th class="px-6 py-4">Tanggal & Sesi</th>
                                <th class="px-6 py-4">Paket Sosialisasi</th>
                                <th class="px-6 py-4 text-center">Detail Peserta</th>
                                <th class="px-6 py-4">Lokasi</th>
                                <th class="px-6 py-4 text-center">Status</th>
                                <th class="px-6 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($submissions as $submission)
                                <tr class="hover:bg-blue-50/30 transition duration-150 group">

                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($submission->activity_date)->locale('id')->translatedFormat('l, d F Y') }} <br>
                                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($submission->activity_time ?? '08:00')->format('H:i') }} WIB</span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">{{ $submission->package_type ?? 'Paket Umum' }}</td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">
                                            {{ $submission->student_count ?? 0 }} Siswa
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600">{{ Str::limit($submission->location, 20) }}</td>

                                    <td class="px-6 py-4 text-center">
                                        @php
                                            $st = strtolower(trim($submission->status));
                                            $pay = strtolower(trim($submission->payment_status ?? ''));
                                            $isReady = str_contains($st, 'approved') || str_contains($st, 'setuju') || str_contains($st, 'paid') || $pay == 'paid';
                                        @endphp

                                        @if($st == 'pending')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                                Menunggu
                                            </span>
                                        @elseif($st == 'rejected')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                Ditolak
                                            </span>
                                        @elseif($isReady)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                                Disetujui
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                                {{ $submission->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if($isReady)
                                            <a href="{{ route('user.submission.print', $submission->id) }}" target="_blank" class="inline-flex items-center gap-1 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold py-1.5 px-3 rounded-lg shadow transition transform hover:scale-105" title="Lihat Surat Izin">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                Lihat Surat
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Belum tersedia</span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-800">Belum ada riwayat pengajuan</h3>
                                            <p class="text-gray-500 text-sm max-w-xs mx-auto mt-1 mb-6">
                                                Mulai ajukan permohonan sekarang untuk mendapatkan layanan.
                                            </p>
                                            <a href="{{ route('submissions.create') }}" class="px-6 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-50 hover:text-blue-600 transition">
                                                + Buat Pengajuan Baru
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between text-xs text-gray-500">
                    <span>Menampilkan data terbaru</span>
                    <span class="italic">SIPERPOS System</span>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
