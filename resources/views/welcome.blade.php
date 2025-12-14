<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>MyRekber - Transaksi Aman & Terpercaya</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                        colors: {
                            primary: {
                                50: '#f5f3ff', 100: '#ede9fe', 500: '#8b5cf6',
                                600: '#7c3aed', 700: '#6d28d9', 900: '#4c1d95',
                            }
                        }
                    }
                }
            }
        </script>
    @endif

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(to right, #7c3aed, #db2777);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="antialiased bg-white text-gray-900 selection:bg-primary-500 selection:text-white">

    <nav x-data="{ open: false }" class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <img class="h-10 w-auto" src="{{ asset('logo.png') }}" alt="MyRekber Logo" onerror="this.style.display='none'">
                    <span class="font-bold text-2xl tracking-tight text-gray-900">MyRekber</span>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-medium text-gray-600 hover:text-primary-600 transition">Keunggulan</a>
                    <a href="{{ route('cara-kerja') }}" class="text-sm font-medium text-gray-600 hover:text-primary-600 transition">Cara Kerja</a>
                    
                    @if (Route::has('login'))
                        <div class="flex items-center gap-4">
                            @auth
                                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 rounded-full hover:bg-primary-700 transition shadow-lg shadow-primary-600/30">
                                    Dashboard &rarr;
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-900 hover:text-primary-600">Masuk</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-gray-900 rounded-full hover:bg-primary-600 transition-all shadow-lg shadow-gray-900/20 hover:shadow-primary-600/30">
                                        Daftar Sekarang
                                    </a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>

                <div class="flex items-center md:hidden">
                    <button @click="open = !open" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" @click.away="open = false" class="md:hidden bg-white border-t border-gray-100 p-4 space-y-4 shadow-lg">
            <a href="#features" class="block text-base font-medium text-gray-600">Keunggulan</a>
            <a href="{{ route('cara-kerja') }}" class="block text-base font-medium text-gray-600">Cara Kerja</a>
            
            <div class="border-t border-gray-100 pt-4 mt-2 space-y-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="block w-full text-center px-4 py-2 bg-primary-600 text-white rounded-lg font-semibold">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 text-gray-600 font-semibold border border-gray-200 rounded-lg">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 bg-gray-900 text-white rounded-lg font-semibold">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
        <div class="absolute top-0 right-0 -z-10 opacity-30 translate-x-1/3 -translate-y-1/4">
            <div class="w-[800px] h-[800px] bg-purple-200 rounded-full blur-3xl mix-blend-multiply filter"></div>
        </div>
        <div class="absolute bottom-0 left-0 -z-10 opacity-30 -translate-x-1/3 translate-y-1/4">
            <div class="w-[600px] h-[600px] bg-blue-200 rounded-full blur-3xl mix-blend-multiply filter"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-50 border border-primary-100 text-primary-600 text-sm font-medium mb-8">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                </span>
                Sistem Rekber #1 Paling Aman
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-gray-900 mb-6">
                Transaksi Aman, <br>
                <span class="gradient-text">Hati Tenang.</span>
            </h1>
            
            <p class="mt-4 text-xl text-gray-500 max-w-2xl mx-auto mb-10">
                Lindungi transaksi jual beli online Anda dari penipuan bersama <b>MyRekber</b>. Dana ditahan di rekening bersama sampai barang diterima dengan baik.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-8 py-4 text-base font-bold text-white bg-gray-900 rounded-full hover:bg-primary-600 hover:shadow-xl hover:shadow-primary-600/20 transition-all duration-300 transform hover:-translate-y-1">
                        Mulai Transaksi Aman
                    </a>
                @endif
                <a href="{{ route('cara-kerja') }}" class="px-8 py-4 text-base font-bold text-gray-700 bg-white border border-gray-200 rounded-full hover:bg-gray-50 hover:border-gray-300 transition-all">
                    Pelajari Cara Kerja
                </a>
            </div>

            <div class="mt-16 grid grid-cols-2 gap-8 md:grid-cols-4 border-t border-gray-100 pt-10">
                <div>
                    <div class="text-3xl font-bold text-gray-900">10k+</div>
                    <div class="text-sm text-gray-500 mt-1">Transaksi Sukses</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-gray-900">Rp 5M+</div>
                    <div class="text-sm text-gray-500 mt-1">Total Dana Diamankan</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-gray-900">24/7</div>
                    <div class="text-sm text-gray-500 mt-1">Support Siaga</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-gray-900">0%</div>
                    <div class="text-sm text-gray-500 mt-1">Kasus Penipuan</div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Kenapa Menggunakan MyRekber?</h2>
                <p class="mt-4 text-gray-500 text-lg">Kami menjembatani kepercayaan antara penjual dan pembeli dengan sistem yang transparan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Keamanan Terjamin</h3>
                    <p class="text-gray-500 leading-relaxed">Dana Anda aman di rekening bersama kami sampai barang diterima sesuai kesepakatan.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Proses Cepat</h3>
                    <p class="text-gray-500 leading-relaxed">Pencairan dana ke penjual diproses instan segera setelah pembeli mengkonfirmasi penerimaan.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100">
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center text-pink-600 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Biaya Rendah</h3>
                    <p class="text-gray-500 leading-relaxed">Biaya administrasi yang sangat kompetitif dan transparan tanpa biaya tersembunyi.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <img class="h-8 w-auto brightness-0 invert" src="{{ asset('logo.png') }}" alt="Logo" onerror="this.style.display='none'">
                <span class="text-lg font-bold">MyRekber</span>
            </div>
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} MyRekber. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>