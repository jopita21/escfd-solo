<x-app-layout>
    <x-slot name="header">
        <div class="bg-blue-900 border-b border-blue-800 shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <h2 class="font-bold text-xl text-white leading-tight">
                    Verifikasi Permohonan: {{ $submission->applicant_name }}
                </h2>
                <p class="text-blue-200 text-xs">ID Pengajuan: #SCFD-{{ str_pad($submission->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-800 uppercase tracking-wider text-sm">Informasi Kegiatan</h3>
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full border border-yellow-200">
                                {{ ucfirst($submission->status) }}
                            </span>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nama Instansi</label>
                                <p class="text-gray-900 font-semibold">{{ $submission->applicant_name }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Paket Layanan</label>
                                <p class="text-blue-700 font-bold">{{ $submission->package->name ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Waktu Pelaksanaan</label>
                                <p class="text-gray-900 font-semibold">
                                    {{ \Carbon\Carbon::parse($submission->date)->format('d F Y') }}
                                    <span class="text-blue-600 ml-1">({{ $submission->session }} WIB)</span>
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Peserta</label>
                                <p class="text-gray-900 font-semibold">{{ $submission->student_count }} Siswa ({{ $submission->student_level }})</p>
                            </div>
                            <div class="md:col-span-2 border-t border-gray-50 pt-4">
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Lokasi Kegiatan</label>
                                <p class="text-gray-700 leading-relaxed">{{ $submission->location }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg border border-blue-100 overflow-hidden sticky top-24">
                        <div class="bg-blue-900 px-6 py-4">
                            <h3 class="font-bold text-white text-sm uppercase tracking-widest">Tindakan Admin</h3>
                        </div>
                        <form action="{{ route('admin.submissions.update', $submission->id) }}" method="POST" class="p-6">
                            @csrf
                            @method('PATCH')

                            <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                                <label class="block text-xs font-bold text-blue-800 uppercase mb-2">Status Pembayaran</label>
                                <p class="text-lg font-extrabold text-gray-900 mb-3">
                                    Total: Rp {{ number_format($submission->total_price, 0, ',', '.') }}
                                </p>

                                <select name="payment_status" id="payment_status" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm">
                                    <option value="unpaid" {{ $submission->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                                    <option value="paid" {{ $submission->payment_status == 'paid' ? 'selected' : '' }}>Sudah Lunas</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="status" class="block text-sm font-bold text-gray-700 mb-2">Ubah Status Pengajuan</label>
                                <select name="status" id="status" class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                                    <option value="pending" {{ $submission->status == 'pending' ? 'selected' : '' }}>Tetap Menunggu</option>
                                    <option value="admin_approved" {{ $submission->status == 'admin_approved' ? 'selected' : '' }}>Verifikasi (Setujui)</option>
                                    <option value="rejected" {{ $submission->status == 'rejected' ? 'selected' : '' }}>Tolak Permohonan</option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-200 flex justify-center items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Simpan Verifikasi
                            </button>

                            <a href="{{ route('admin.submissions.index') }}" class="block text-center mt-4 text-sm font-semibold text-gray-500 hover:text-gray-700">
                                Kembali ke Daftar
                            </a>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
