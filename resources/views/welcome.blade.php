<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'My Rekber') }}</title>

    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .grid-pattern {
            background-image: radial-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .text-glow { text-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .dark .glass-card {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-white antialiased selection:bg-indigo-500 selection:text-white overflow-x-hidden">

    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-gradient-to-b from-indigo-100 to-transparent dark:from-indigo-950/30 blur-3xl opacity-60"></div>
        <div class="absolute inset-0 grid-pattern opacity-50"></div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl"></div>
    </div>

    <nav class="relative z-50 w-full max-w-7xl mx-auto px-6 lg:px-8 pt-6">
        <div class="glass-card rounded-2xl px-6 py-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-md">
                <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent dark:from-indigo-400 dark:to-purple-400">
                    MY REKBER.
                </span>
            </div>

            @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-slate-900 dark:bg-white dark:text-slate-900 rounded-xl hover:opacity-90 transition-all shadow-lg shadow-slate-200/50 dark:shadow-none">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-white transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 dark:shadow-indigo-900/30">
                                Daftar Sekarang
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <main class="relative z-10 w-full max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-24 flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
        
        <div class="flex-1 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-600 text-xs font-bold uppercase tracking-wider mb-6 dark:bg-indigo-950/50 dark:border-indigo-800 dark:text-indigo-400">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Platform #1 Terpercaya
            </div>
            
            <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-6 leading-[1.1]">
                Transaksi Aman, <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-glow">Hati Tenang.</span>
            </h1>
            
            <p class="text-lg text-slate-600 dark:text-slate-300 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                Jembatan keamanan untuk setiap transaksi digital Anda. Lindungi uang Anda dari penipuan dengan sistem Escrow otomatis, transparan, dan pencairan super cepat.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 text-base font-bold text-white bg-slate-900 rounded-2xl hover:bg-slate-800 hover:-translate-y-1 transition-all shadow-xl shadow-slate-200 dark:bg-white dark:text-slate-900 dark:shadow-slate-900/20">
                    Mulai Transaksi Aman
                </a>
                <a href="#features" class="w-full sm:w-auto px-8 py-4 text-base font-bold text-slate-700 bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-700">
                    Pelajari Cara Kerja
                </a>
            </div>

            <div class="mt-12 flex items-center justify-center lg:justify-start gap-8 lg:gap-12 border-t border-slate-200 dark:border-slate-800 pt-8">
                <div>
                    <p class="text-3xl font-extrabold text-slate-900 dark:text-white">10K+</p>
                    <p class="text-sm font-medium text-slate-500">Pengguna</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-slate-900 dark:text-white">Rp 5M+</p>
                    <p class="text-sm font-medium text-slate-500">Diamankan</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-slate-900 dark:text-white">24/7</p>
                    <p class="text-sm font-medium text-slate-500">Support</p>
                </div>
            </div>
        </div>

        <div class="flex-1 relative w-full max-w-lg lg:max-w-none">
            <div class="absolute -top-10 -right-10 w-72 h-72 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
            <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse delay-1000"></div>

            <div class="relative glass-card p-6 rounded-3xl shadow-2xl transform rotate-2 hover:rotate-0 transition-transform duration-500">
                <div class="flex items-center justify-between mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <div class="h-2.5 w-24 bg-slate-200 dark:bg-slate-700 rounded mb-1.5"></div>
                            <div class="h-2 w-16 bg-slate-100 dark:bg-slate-800 rounded"></div>
                        </div>
                    </div>
                    <div class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">
                        Dana Diamankan
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700">
                        <div class="flex justify-between items-center mb-2">
                            <div class="h-2 w-20 bg-slate-200 dark:bg-slate-600 rounded"></div>
                            <div class="h-2 w-12 bg-slate-200 dark:bg-slate-600 rounded"></div>
                        </div>
                        <div class="h-8 w-32 bg-slate-300 dark:bg-slate-600 rounded mb-2"></div>
                        <div class="w-full h-1 bg-slate-200 rounded-full overflow-hidden">
                            <div class="w-2/3 h-full bg-indigo-500"></div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex-1 h-10 bg-indigo-600 rounded-xl"></div>
                        <div class="w-10 h-10 bg-slate-100 dark:bg-slate-700 rounded-xl"></div>
                    </div>
                </div>

                <div class="absolute -bottom-6 -left-6 bg-white dark:bg-slate-800 p-4 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 flex items-center gap-3 animate-bounce">
                    <div class="p-2 bg-green-100 text-green-600 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-bold uppercase">Status</p>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">Pencairan Sukses!</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <section id="features" class="relative z-10 py-20 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-slate-600 dark:text-slate-400">Kami membangun sistem yang tidak hanya aman, tetapi juga mudah digunakan oleh siapa saja, kapan saja.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-14 h-14 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Keamanan Tingkat Tinggi</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Dana ditahan di rekening bersama hingga barang diterima sesuai kesepakatan. Anti penipuan.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900/30 text-purple-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Proses Kilat</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Sistem otomatis memverifikasi dan meneruskan dana segera setelah konfirmasi pembeli.</p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Biaya Transparan</h3>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Tanpa biaya tersembunyi. Kalkulasi fee admin jelas di awal sebelum Anda bertransaksi.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-white dark:bg-slate-950 py-12 border-t border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="w-8 h-8 grayscale opacity-50">
                <span class="text-sm font-semibold text-slate-400">© {{ date('Y') }} My Rekber System.</span>
            </div>
            <div class="flex gap-6 text-sm font-medium text-slate-500">
                <a href="#" class="hover:text-indigo-600 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-indigo-600 transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-indigo-600 transition-colors">Contact</a>
            </div>
        </div>
    </footer>

</body>
</html>