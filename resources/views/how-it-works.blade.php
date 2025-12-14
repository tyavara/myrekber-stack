<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cara Kerja - MyRekber</title>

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
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="antialiased bg-white text-gray-900 selection:bg-primary-500 selection:text-white">

    <nav x-data="{ open: false }" class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3 hover:opacity-80 transition">
                    <img class="h-10 w-auto" src="{{ asset('logo.png') }}" alt="Logo" onerror="this.style.display='none'">
                    <span class="font-bold text-2xl tracking-tight text-gray-900">MyRekber</span>
                </a>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 hover:text-primary-600 transition">Kembali ke Beranda</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary-600 rounded-full hover:bg-primary-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-gray-900 rounded-full hover:bg-primary-600 transition">Masuk</a>
                    @endauth
                </div>

                <div class="flex items-center md:hidden">
                    <button @click="open = !open" class="text-gray-500 hover:text-primary-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        <div x-show="open" @click.away="open = false" class="md:hidden bg-white border-t border-gray-100 p-4">
            <a href="{{ route('home') }}" class="block w-full text-center px-4 py-3 text-gray-600 font-semibold border border-gray-200 rounded-lg mb-2">Kembali ke Beranda</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block w-full text-center px-4 py-3 bg-primary-600 text-white rounded-lg font-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 bg-gray-900 text-white rounded-lg font-semibold">Masuk</a>
            @endauth
        </div>
    </nav>

    <section class="pt-32 pb-16 bg-gradient-to-b from-primary-50 to-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <span class="text-primary-600 font-bold tracking-wider uppercase text-sm">Alur Transaksi</span>
            <h1 class="mt-4 text-4xl md:text-5xl font-extrabold text-gray-900">
                Cara Kerja <span class="text-primary-600">MyRekber</span>
            </h1>
            <p class="mt-6 text-xl text-gray-500 leading-relaxed">
                Kami menjadi perantara netral untuk memastikan uang dan barang aman hingga transaksi selesai.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="relative">
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-200 md:hidden"></div>
                
                <div class="space-y-12 md:space-y-0 md:grid md:grid-cols-3 md:gap-x-8 md:gap-y-16">

                    <div class="relative flex md:block items-start group">
                        <div class="absolute left-0 md:relative md:left-auto flex items-center justify-center w-16 h-16 bg-white border-4 border-primary-100 rounded-full z-10 group-hover:border-primary-500 transition-colors duration-300">
                            <span class="text-2xl">🤝</span>
                        </div>
                        <div class="ml-24 md:ml-0 md:mt-6">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-700 transition">1. Kesepakatan</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                                Penjual dan Pembeli menyepakati harga barang/jasa, ongkir, dan spesifikasi produk.
                            </p>
                        </div>
                    </div>

                    <div class="hidden md:block absolute top-8 left-[28%] w-[10%] border-t-2 border-dashed border-gray-300"></div>

                    <div class="relative flex md:block items-start group">
                        <div class="absolute left-0 md:relative md:left-auto flex items-center justify-center w-16 h-16 bg-white border-4 border-primary-100 rounded-full z-10 group-hover:border-primary-500 transition-colors duration-300">
                            <span class="text-2xl">💳</span>
                        </div>
                        <div class="ml-24 md:ml-0 md:mt-6">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-700 transition">2. Pembayaran</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                                Pembeli mentransfer dana ke rekening resmi <b>MyRekber</b>. Kami mengamankan dana tersebut.
                            </p>
                        </div>
                    </div>

                    <div class="hidden md:block absolute top-8 left-[61%] w-[10%] border-t-2 border-dashed border-gray-300"></div>

                    <div class="relative flex md:block items-start group">
                        <div class="absolute left-0 md:relative md:left-auto flex items-center justify-center w-16 h-16 bg-white border-4 border-primary-100 rounded-full z-10 group-hover:border-primary-500 transition-colors duration-300">
                            <span class="text-2xl">📦</span>
                        </div>
                        <div class="ml-24 md:ml-0 md:mt-6">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-700 transition">3. Pengiriman</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                                Penjual mengirim barang atau mengerjakan jasa setelah mendapat notifikasi aman dari kami.
                            </p>
                        </div>
                    </div>

                    <div class="relative flex md:block items-start group md:col-start-1 md:row-start-2">
                         <div class="absolute left-0 md:relative md:left-auto flex items-center justify-center w-16 h-16 bg-white border-4 border-primary-100 rounded-full z-10 group-hover:border-primary-500 transition-colors duration-300">
                            <span class="text-2xl">🔍</span>
                        </div>
                        <div class="ml-24 md:ml-0 md:mt-6">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary-700 transition">4. Konfirmasi</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                                Pembeli menerima barang, mengecek kondisi, dan melakukan konfirmasi penerimaan di sistem.
                            </p>
                        </div>
                    </div>

                    <div class="hidden md:block absolute top-[260px] left-[28%] w-[10%] border-t-2 border-dashed border-gray-300"></div>

                    <div class="relative flex md:block items-start group md:col-start-2 md:row-start-2">
                        <div class="absolute left-0 md:relative md:left-auto flex items-center justify-center w-16 h-16 bg-white border-4 border-green-100 rounded-full z-10 group-hover:border-green-500 transition-colors duration-300">
                            <span class="text-2xl">💸</span>
                        </div>
                        <div class="ml-24 md:ml-0 md:mt-6">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-green-600 transition">5. Pencairan</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                                Transaksi Selesai! Dana diteruskan ke Penjual secara instan (Realtime).
                            </p>
                        </div>
                    </div>
                    
                    <div class="hidden md:flex flex-col items-center justify-center md:col-start-3 md:row-start-2 opacity-50">
                        <div class="text-6xl mb-2">🎉</div>
                        <span class="text-sm font-semibold text-gray-400">Transaksi Beres!</span>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-10">Pertanyaan Umum</h2>
            
            <div class="space-y-4" x-data="{ selected: null }">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full px-6 py-4 text-left flex justify-between items-center bg-white hover:bg-gray-50">
                        <span class="font-semibold text-gray-900">Berapa lama proses pencairan dana?</span>
                        <span x-show="selected !== 1">+</span><span x-show="selected === 1">-</span>
                    </button>
                    <div x-show="selected === 1" class="px-6 py-4 bg-gray-50 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                        Pencairan dana diproses secara otomatis (real-time) segera setelah pembeli melakukan konfirmasi penerimaan barang.
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full px-6 py-4 text-left flex justify-between items-center bg-white hover:bg-gray-50">
                        <span class="font-semibold text-gray-900">Apa yang terjadi jika barang tidak sesuai?</span>
                        <span x-show="selected !== 2">+</span><span x-show="selected === 2">-</span>
                    </button>
                    <div x-show="selected === 2" class="px-6 py-4 bg-gray-50 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                        Pembeli dapat mengajukan komplain. Dana akan ditahan (freeze) oleh MyRekber hingga ada kesepakatan solusi (retur barang atau refund dana).
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <button @click="selected !== 3 ? selected = 3 : selected = null" class="w-full px-6 py-4 text-left flex justify-between items-center bg-white hover:bg-gray-50">
                        <span class="font-semibold text-gray-900">Apakah ada biaya admin?</span>
                        <span x-show="selected !== 3">+</span><span x-show="selected === 3">-</span>
                    </button>
                    <div x-show="selected === 3" class="px-6 py-4 bg-gray-50 text-gray-600 text-sm leading-relaxed border-t border-gray-100">
                        Ya, biaya admin kami sangat kompetitif mulai dari Rp 1.000 tergantung nominal transaksi. Biaya ditanggung oleh pihak yang disepakati (penjual/pembeli).
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-900 text-center px-4">
        <h2 class="text-3xl font-bold text-white mb-6">Siap Bertransaksi Aman?</h2>
        <p class="text-gray-400 mb-8 max-w-2xl mx-auto">Bergabunglah dengan ribuan pengguna lain yang telah mempercayakan keamanan transaksi mereka.</p>
        <a href="{{ route('register') }}" class="inline-block px-8 py-4 bg-primary-600 text-white font-bold rounded-full hover:bg-primary-500 transition transform hover:-translate-y-1 shadow-lg shadow-primary-900/50">
            Daftar Gratis Sekarang
        </a>
    </section>

    <footer class="bg-gray-900 border-t border-gray-800 py-8 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} MyRekber. All rights reserved.
    </footer>
</body>
</html>