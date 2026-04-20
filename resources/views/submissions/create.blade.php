<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Buat Permohonan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-8 bg-white border-b border-gray-200">

                    <div class="mb-6 pb-4 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-blue-900">Formulir Pengajuan Sosialisasi</h3>
                        <p class="text-sm text-gray-500">Sistem akan menghitung kebutuhan armada berdasarkan jumlah siswa.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4">
                            <ul class="list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Instansi / Sekolah</label>
                            <input type="text" name="applicant_name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200"
                                   value="{{ old('applicant_name', Auth::user()->name) }}" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rencana Tanggal</label>
                                <input type="date" name="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200"
                                       value="{{ old('date') }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sesi Waktu</label>
                                <select name="session" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200" required>
                                    <option value="">-- Pilih Sesi --</option>
                                    <option value="08:00">Pagi (08:00 WIB)</option>
                                    <option value="10:00">Siang (10:00 WIB)</option>
                                    <option value="13:00">Sore (13:00 WIB)</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Peserta (Siswa)</label>
                                <input type="number" name="student_count" id="student_count" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200"
                                       value="{{ old('student_count') }}" min="1" required placeholder="Contoh: 100">
                                <p class="text-xs text-gray-500 mt-1">*Jika 100 orang atau lebih, wajib di lingkungan sekolah.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenjang / Tingkat</label>
                                <select name="student_level" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200" required>
                                    <option value="TK">TK / PAUD</option>
                                    <option value="SD">SD / MI</option>
                                    <option value="SMP">SMP / MTS</option>
                                    <option value="SMA">SMA / SMK</option>
                                    <option value="UMUM">Umum</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Paket Armada</label>
                            <select name="package_id" id="package_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200" required>
                                <option value="">-- Pilih Paket --</option>
                                <option value="1" data-capacity="40" data-price="1000000">Bus Tingkat Werkudara (Max. 40) - Rp 1jt</option>
                                <option value="2" data-capacity="50" data-price="525000">AKW / Angkutan Wisata (Max. 50) - Rp 525rb</option>
                                <option value="3" data-capacity="60" data-price="1000000">Bus Mayapada (Max. 60) - Rp 1jt</option>
                            </select>
                            
                            <div id="cost-info" class="hidden mt-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                <p class="text-sm text-blue-800 font-bold" id="cost-text"></p>
                                <p class="text-xs text-blue-600 mt-1" id="cost-detail"></p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Permintaan Pembicara (Opsional)</label>
                            <input type="text" name="speaker" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200" placeholder="Nama pembicara...">
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kegiatan</label>
                            <textarea name="location" id="location" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-200" required></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">KTP Pemohon</label>
                                <input type="file" name="ktp" accept="image/*" class="w-full text-sm text-gray-500 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-md" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Surat Permohonan</label>
                                <input type="file" name="surat" accept=".pdf,image/*" class="w-full text-sm text-gray-500 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-md" required>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <button type="submit" class="px-6 py-2 bg-blue-900 text-white font-bold rounded-lg hover:bg-blue-800 shadow-md transition">
                                Kirim Permohonan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const studentInput = document.getElementById('student_count');
            const locationInput = document.getElementById('location');
            const packageSelect = document.getElementById('package_id');
            const costInfo = document.getElementById('cost-info');
            const costText = document.getElementById('cost-text');
            const costDetail = document.getElementById('cost-detail');

            function calculate() {
                const count = parseInt(studentInput.value) || 0;
                
                // 1. LOGIKA LOKASI (>= 100 Sekolah)
                if (count >= 100) {
                    locationInput.value = "Lingkungan Sekolah / Instansi";
                    locationInput.readOnly = true;
                    locationInput.classList.add('bg-gray-100', 'cursor-not-allowed');
                } else {
                    if (locationInput.value === "Lingkungan Sekolah / Instansi") {
                        locationInput.value = "";
                    }
                    locationInput.readOnly = false;
                    locationInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
                }

                // 2. LOGIKA HITUNG HARGA (MULTIPLY)
                const selectedOption = packageSelect.options[packageSelect.selectedIndex];
                const capacity = parseInt(selectedOption.getAttribute('data-capacity')) || 0;
                const price = parseInt(selectedOption.getAttribute('data-price')) || 0;

                if (count > 0 && capacity > 0) {
                    // Hitung butuh berapa unit (pembulatan ke atas)
                    // Contoh AKW: 80 siswa / 50 = 1.6 -> Jadi 2 Paket AKW
                    const unitsNeeded = Math.ceil(count / capacity);
                    const totalPrice = unitsNeeded * price;

                    // Format Rupiah
                    const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(totalPrice);

                    costInfo.classList.remove('hidden');
                    costText.innerText = `Estimasi Biaya: ${formattedPrice}`;
                    costDetail.innerText = `${count} Siswa membutuhkan ${unitsNeeded} paket armada.`;
                } else {
                    costInfo.classList.add('hidden');
                }
            }

            studentInput.addEventListener('input', calculate);
            packageSelect.addEventListener('change', calculate);
        });
    </script>
</x-app-layout>