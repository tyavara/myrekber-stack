<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MyRekber') }} - Transaksi Aman</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Smooth Gradient Text */
        .text-gradient {
            background: linear-gradient(to right, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Soft Shadow Custom */
        .shadow-soft {
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="antialiased bg-white text-slate-600">

    <nav x-data="{ open: false }" class="fixed w-full z-50 top-0 bg-white/80 backdrop-blur-lg border-b border-slate-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <div class="flex items-center gap-2 cursor-pointer">
                    <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd" d="M12.516 2.17a.75.75 0 00-1.032 0 11.209 11.209 0 01-7.877 3.08.75.75 0 00-.722.515A12.74 12.74 0 002.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 00.374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.339-.257-2.64-.722-3.848a.75.75 0 00-.722-.515 11.209 11.209 0 01-7.877-3.08zM12 13.25a.75.75 0 00.75-.75V6.375a.75.75 0 00-1.5 0V12.5c0 .414.336.75.75.75zm0 3.5a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-slate-900 tracking-tight">MyRekber</span>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#keunggulan" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Keunggulan</a>
                    <a href="#cara-kerja" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Cara Kerja</a>
                </div>

                <div class="hidden md:flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-slate-900 text-white px-5 py-2.5 rounded-full text-sm font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-900/20">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>

                <div class="md:hidden flex items-center">
                    <button @click="open = !open" class="text-slate-500 hover:text-slate-900 focus:outline-none">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-collapse class="md:hidden bg-white border-t border-slate-100 shadow-xl">
            <div class="flex flex-col p-4 space-y-3">
                <a href="#keunggulan" class="text-base font-medium text-slate-600 hover:text-blue-600 py-2">Keunggulan</a>
                <a href="#cara-kerja" class="text-base font-medium text-slate-600 hover:text-blue-600 py-2">Cara Kerja</a>
                <div class="h-px bg-slate-100 my-2"></div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-base font-bold text-slate-900 py-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-base font-medium text-slate-600 py-2">Masuk Akun</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white text-center py-3 rounded-xl font-bold mt-2 shadow-lg shadow-blue-600/20">Buat Akun Baru</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full z-0 pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl mix-blend-multiply animate-pulse"></div>
            <div class="absolute top-20 right-10 w-72 h-72 bg-purple-400/20 rounded-full blur-3xl mix-blend-multiply animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-wider mb-8">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span> Live Transaction Safe
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                Transaksi Online, <br class="hidden md:block" />
                <span class="text-gradient">Tanpa Rasa Cemas.</span>
            </h1>
            
            <p class="text-lg md:text-xl text-slate-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                Kami adalah pihak ketiga netral yang menahan dana Anda hingga barang diterima. Mencegah penipuan jual beli online sejak hari pertama.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                 @if (Route::has('register'))
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-blue-600 text-white rounded-full font-bold text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-600/30 transform hover:-translate-y-1">
                    Mulai Transaksi Aman
                </a>
                @endif
                <a href="#cara-kerja" class="w-full sm:w-auto px-8 py-4 bg-white text-slate-700 border border-slate-200 rounded-full font-bold text-lg hover:bg-slate-50 transition">
                    Lihat Cara Kerja
                </a>
            </div>

            <div class="mt-16 pt-8 border-t border-slate-100 flex flex-wrap justify-center gap-8 md:gap-16 opacity-70 grayscale hover:grayscale-0 transition duration-500">
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-semibold text-slate-500">Dana Terjamin 100%</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-semibold text-slate-500">Pencairan Cepat</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="font-semibold text-slate-500">Ribuan Pengguna</span>
                </div>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-16 md:text-center max-w-3xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Mengapa Harus Rekber?</h2>
                <p class="text-slate-500 text-lg">Keamanan adalah prioritas. Kami membangun sistem yang melindungi kedua belah pihak secara adil.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-soft hover:shadow-lg transition duration-300 border border-slate-100">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Escrow Account</h3>
                    <p class="text-slate-500 leading-relaxed">Dana pembeli tersimpan aman di rekening bersama. Penjual kirim barang tanpa ragu, pembeli bayar tanpa takut hilang.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-soft hover:shadow-lg transition duration-300 border border-slate-100">
                    <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600 mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Real-time Notification</h3>
                    <p class="text-slate-500 leading-relaxed">Setiap langkah transaksi diperbarui secara otomatis via notifikasi. Transparansi total dari awal hingga akhir.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-soft hover:shadow-lg transition duration-300 border border-slate-100">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mb-6">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">Verifikasi Pengguna</h3>
                    <p class="text-slate-500 leading-relaxed">Kami meminimalisir akun palsu dengan sistem verifikasi identitas, menciptakan ekosistem yang lebih sehat.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-wide uppercase text-sm">Alur Sederhana</span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mt-2">Cara Kerja MyRekber</h2>
            </div>

            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-slate-100 -z-10"></div>

                <div class="relative bg-white pt-4 text-center">
                    <div class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl font-bold text-blue-600 mb-6 shadow-sm">1</div>
                    <h3 class="text-lg font-bold text-slate-900">Buat Transaksi</h3>
                    <p class="text-slate-500 mt-2 text-sm px-6">Sepakati harga dengan lawan transaksi, lalu buat "Room" baru di dashboard.</p>
                </div>

                <div class="relative bg-white pt-4 text-center">
                    <div class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl font-bold text-blue-600 mb-6 shadow-sm">2</div>
                    <h3 class="text-lg font-bold text-slate-900">Deposit & Kirim</h3>
                    <p class="text-slate-500 mt-2 text-sm px-6">Pembeli transfer ke Rekber. Penjual mengirim barang setelah ada konfirmasi aman.</p>
                </div>

                <div class="relative bg-white pt-4 text-center">
                    <div class="w-24 h-24 mx-auto bg-white border-4 border-blue-50 rounded-full flex items-center justify-center text-3xl font-bold text-blue-600 mb-6 shadow-sm">3</div>
                    <h3 class="text-lg font-bold text-slate-900">Selesai</h3>
                    <p class="text-slate-500 mt-2 text-sm px-6">Barang diterima. Pembeli klik "Selesai". Dana otomatis cair ke penjual.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-900 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Siap Bertransaksi Aman?</h2>
             @if (Route::has('register'))
            <a href="{{ route('register') }}" class="inline-block bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 px-10 rounded-full transition shadow-lg shadow-blue-500/50 mb-12">
                Buat Akun Gratis
            </a>
            @endif

            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center opacity-60 text-sm">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <span class="font-bold text-lg">MyRekber</span>
                </div>
                <p>&copy; {{ date('Y') }} MyRekber. All rights reserved.</p>
            </div>
        </div>
    </section>

</body>
</html>