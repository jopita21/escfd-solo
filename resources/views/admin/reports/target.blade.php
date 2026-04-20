<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 border-b border-blue-700 shadow-lg -m-4 p-6 sm:px-10 mb-8 rounded-b-3xl relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10 transform translate-x-10 -translate-y-10">
                <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zm0 9l2.5-1.25L12 8.5l-2.5 1.25L12 11zm0 2.5l-5-2.5-5 2.5L12 22l10-8.5-5-2.5-5 2.5z"/></svg>
            </div>

            <div class="flex justify-between items-center relative z-10">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 shadow-inner">
                        <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-2xl text-white leading-tight tracking-wide">
                            Laporan Target Kinerja
                        </h2>
                        <p class="text-blue-200 text-sm font-medium">Monitoring Realisasi Program Edukasi Dishub</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center px-4 py-2 bg-blue-950/50 rounded-lg border border-blue-700/50 text-blue-100 text-sm backdrop-blur-sm">
                    <span class="mr-2 px-2 py-0.5 rounded bg-yellow-500 text-blue-900 text-xs font-bold">
                        Tahun {{ now()->year }}
                    </span>
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 relative overflow-hidden group hover:shadow-lg transition duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>

                <div class="flex items-center justify-between mb-6 relative z-10">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            Target Siswa Ter-Edukasi (Safety Riding)
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Akumulasi peserta didik dari seluruh kegiatan sosialisasi.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-extrabold {{ $progress_percentage >= 50 ? 'text-blue-600' : 'text-yellow-500' }}">
                            {{ number_format($progress_percentage, 1) }}%
                        </span>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pencapaian</p>
                    </div>
                </div>

                <div class="relative z-10">
                    <div class="flex items-end mb-2">
                        <span class="text-5xl font-extrabold text-blue-900 tracking-tighter">{{ number_format($siswa_realisasi) }}</span>
                        <span class="text-lg text-gray-400 font-medium ml-2 mb-1">/ {{ number_format($target) }} Siswa</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden shadow-inner">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-700 h-3 rounded-full transition-all duration-1000 ease-out relative"
                             style="width: {{ min(100, $progress_percentage) }}%">
                             <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 mt-3 italic">*Target minimal 2.000 siswa per tahun sesuai rencana kerja Dishub.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition duration-300">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex items-center gap-2">
                        <div class="p-1.5 bg-blue-100 rounded text-blue-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="font-bold text-gray-800">Realisasi Per Bulan</h3>
                    </div>

                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-white">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Bulan</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Jumlah Siswa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 bg-white">
                                @php
                                    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                @for ($i = 0; $i < 12; $i++)
                                    @php
                                        // Pastikan variabel $monthly_data dikirim dari Controller
                                        $monthData = $monthly_data->firstWhere('month', $i + 1);
                                        $siswaCount = $monthData ? $monthData->total_siswa : 0;
                                    @endphp
                                    <tr class="hover:bg-blue-50/30 transition duration-150">
                                        <td class="px-6 py-2.5 text-sm text-gray-600 font-medium">{{ $months[$i] }}</td>
                                        <td class="px-6 py-2.5 text-sm text-right">
                                            @if($siswaCount > 0)
                                                <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ number_format($siswaCount) }}</span>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                            <tfoot class="bg-gray-50 border-t border-gray-100">
                                <tr>
                                    <td class="px-6 py-3 text-sm font-bold text-gray-700">TOTAL TAHUNAN</td>
                                    <td class="px-6 py-3 text-sm font-bold text-right text-blue-900">{{ number_format($siswa_realisasi) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 flex-grow">
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mb-5 shadow-sm">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>

                        <h3 class="text-xl font-bold text-gray-800 mb-3">Laporan Administrasi</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            Data ini dikompilasi secara otomatis oleh sistem sebagai bahan laporan pertanggungjawaban resmi kepada <strong>Administrasi Pemerintah Kota Surakarta</strong>.
                        </p>

                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Rekapitulasi jumlah siswa (Peserta)
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Sebaran lokasi kegiatan
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Jenis paket sosialisasi yang diminati
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('pimpinan.download.laporan') }}"
                       class="group w-full flex justify-between items-center px-6 py-4 bg-blue-900 text-white text-sm font-bold rounded-2xl shadow-lg hover:bg-blue-800 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Unduh Laporan PDF
                        </span>
                        <span class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center group-hover:bg-white/30 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
