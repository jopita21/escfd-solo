<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPERPOS - Dinas Perhubungan Surakarta</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Animasi Masuk (Fade In Up) */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi Melayang (Floating) untuk Logo */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-delay-100 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-200 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-300 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-500 { animation-delay: 0.5s; opacity: 0; }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased font-sans">

    <div class="relative min-h-screen bg-cover bg-center bg-fixed"
         style="background-image: url('{{ asset('images/background-dishub.jpg') }}');">

        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/95 via-blue-900/80 to-blue-800/60 z-0"></div>

        <nav class="fixed w-full z-50 transition-all duration-300 bg-white/10 backdrop-blur-md border-b border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center gap-3">
                            <img src="{{ asset('images/logo-dishub.png') }}" alt="Logo Dishub" class="h-10 w-auto drop-shadow-md">
                            <div class="text-white">
                                <h1 class="font-bold text-xl leading-none tracking-tight">SIPERPOS</h1>
                                <p class="text-[10px] text-blue-100 tracking-widest uppercase font-medium mt-0.5">Dinas Perhubungan Surakarta</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm text-white hover:text-yellow-400 font-semibold transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-white hover:text-yellow-400 font-semibold transition px-4 py-2">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-yellow-500 hover:bg-yellow-400 text-blue-900 text-sm font-bold rounded-full shadow-lg hover:shadow-yellow-500/50 transition transform hover:scale-105">
                                        Daftar Sekarang
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center min-h-screen pt-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <div class="text-center lg:text-left">
                    <div class="inline-block animate-fade-in-up">
                        <span class="py-1 px-4 rounded-full bg-blue-800/50 border border-blue-400/30 text-blue-200 text-xs font-bold tracking-widest uppercase backdrop-blur-sm mb-6">
                            Pelayanan Digital Terpadu
                        </span>
                    </div>

                    <h1 class="mt-4 text-5xl sm:text-6xl font-extrabold text-white tracking-tight leading-tight animate-fade-in-up animate-delay-100">
                        Sistem Permohonan <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-500 filter drop-shadow-lg">
                            Sosialisasi & Edukasi
                        </span>
                    </h1>

                    <p class="mt-6 text-lg text-blue-100/90 max-w-2xl mx-auto lg:mx-0 leading-relaxed animate-fade-in-up animate-delay-200">
                        Platform resmi Dinas Perhubungan Kota Surakarta untuk pengajuan edukasi keselamatan lalu lintas, layanan Bus Tingkat Werkudara, dan angkutan wisata secara online, cepat, dan transparan.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start animate-fade-in-up animate-delay-300">
                        <a href="{{ route('register') }}" class="group relative px-8 py-4 bg-yellow-500 text-blue-900 font-bold rounded-full shadow-xl overflow-hidden transition-all hover:scale-105 active:scale-95">
                            <div class="absolute inset-0 w-full h-full bg-white/30 group-hover:translate-x-full transition-transform duration-500 ease-out -translate-x-full transform skew-x-12 origin-left"></div>
                            <span class="relative flex items-center gap-2">
                                Ajukan Permohonan
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </span>
                        </a>

                        <a href="#fitur" class="px-8 py-4 bg-white/10 text-white font-semibold rounded-full border border-white/20 hover:bg-white/20 backdrop-blur-sm transition-all hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                            <span>Pelajari Alur</span>
                        </a>
                    </div>
                </div>

                <div class="hidden lg:flex justify-center relative animate-fade-in-up animate-delay-500">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl animate-pulse"></div>

                    <div class="relative z-10 p-10 bg-white/5 backdrop-blur-xl rounded-full border border-white/10 shadow-2xl animate-float">
                        <img src="{{ asset('images/logo-dishub.png') }}" alt="Logo Besar Dishub" class="w-48 h-auto drop-shadow-2xl">
                    </div>

                    <div class="absolute top-10 right-20 p-4 bg-yellow-500 rounded-2xl shadow-lg animate-bounce" style="animation-duration: 3s;">
                        <svg class="w-8 h-8 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce text-white/50 hidden md:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            </div>
        </div>
    </div>

    <div id="fitur" class="py-24 bg-gray-50 relative z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-blue-600 font-bold tracking-wide uppercase text-sm mb-2">Layanan Unggulan</h2>
                <h2 class="text-4xl font-extrabold text-gray-900">
                    Solusi Transportasi & Edukasi
                </h2>
                <div class="w-24 h-1 bg-yellow-400 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150 group-hover:bg-blue-100"></div>
                    <div class="relative z-10 w-14 h-14 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center mb-6 text-2xl shadow-inner group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Edukasi Sekolah</h3>
                    <p class="text-gray-500 leading-relaxed relative z-10">Program sosialisasi keselamatan lalu lintas yang interaktif langsung ke sekolah-sekolah di Surakarta.</p>
                </div>

                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150 group-hover:bg-yellow-100"></div>
                    <div class="relative z-10 w-14 h-14 bg-yellow-100 text-yellow-700 rounded-xl flex items-center justify-center mb-6 text-2xl shadow-inner group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Bus Tingkat Werkudara</h3>
                    <p class="text-gray-500 leading-relaxed relative z-10">Reservasi kunjungan edukasi transportasi sambil menikmati keindahan sejarah kota Solo.</p>
                </div>

                <div class="group bg-white p-8 rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-green-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150 group-hover:bg-green-100"></div>
                    <div class="relative z-10 w-14 h-14 bg-green-100 text-green-700 rounded-xl flex items-center justify-center mb-6 text-2xl shadow-inner group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Angkutan Wisata</h3>
                    <p class="text-gray-500 leading-relaxed relative z-10">Pengurusan izin operasional angkutan kawasan wisata untuk kebutuhan pariwisata terintegrasi.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-200 py-10 relative z-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <img src="{{ asset('images/logo-dishub.png') }}" alt="Logo Footer" class="h-12 w-auto mx-auto mb-4 opacity-80 grayscale hover:grayscale-0 transition-all">
            <p class="text-sm text-gray-500 mb-2">Dikelola oleh Dinas Perhubungan Kota Surakarta</p>
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} SIPERPOS. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
