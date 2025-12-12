<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rekber System' }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" 
         x-show="sidebarOpen" 
         x-transition.opacity 
         @click="sidebarOpen = false" 
         style="display: none;">
    </div>

    <aside class="fixed top-0 left-0 z-50 h-screen w-64 bg-white border-r border-slate-200 transition-transform duration-300 lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <div class="flex items-center justify-center h-16 border-b border-slate-100">
            <h1 class="text-xl font-bold text-indigo-600 tracking-tight flex items-center gap-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                MY REKBER<span class="text-slate-400">.</span>
            </h1>
        </div>

        <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-4rem)]">
            
            @if(auth()->user()->role === 'admin')
                <div class="pb-2"><p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Administrator</p></div>
                
                <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" icon="home">Dashboard</x-nav-link>
                <x-nav-link href="{{ route('admin.withdrawals') }}" :active="request()->routeIs('admin.withdrawals')" icon="credit-card">Kelola Penarikan</x-nav-link>
                
                <x-nav-link href="{{ route('admin.support') }}" :active="request()->routeIs('admin.support')" icon="chat">
                    <span>Pusat Bantuan</span>
                    @if(\App\Models\SupportRoom::where('has_unread_admin', true)->exists())
                        <span class="ml-auto w-2 h-2 bg-red-500 rounded-full animate-pulse shadow-sm shadow-red-300"></span>
                    @endif
                </x-nav-link>
                
                <x-nav-link href="{{ route('users') }}" :active="request()->routeIs('users')" icon="users">User Management</x-nav-link>
                <x-nav-link href="{{ route('admin.settings') }}" :active="request()->routeIs('admin.settings')" icon="cog">Pengaturan Sistem</x-nav-link>
            @endif

            @if(auth()->user()->role === 'user')
                <div class="pb-2 {{ auth()->user()->role === 'admin' ? 'pt-6' : '' }}"><p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Menu User</p></div>
                
                <x-nav-link href="{{ route('user.dashboard') }}" :active="request()->routeIs('user.dashboard')" icon="home">Dashboard Saya</x-nav-link>
                <x-nav-link href="{{ route('transaction.create') }}" :active="request()->routeIs('transaction.create')" icon="plus">Buat Transaksi</x-nav-link>
                <x-nav-link href="{{ route('user.transactions') }}" :active="request()->routeIs('user.transactions')" icon="clock">Riwayat Transaksi</x-nav-link>
                <x-nav-link href="{{ route('user.wallet') }}" :active="request()->routeIs('user.wallet')" icon="credit-card">Dompet & Pencairan</x-nav-link>
                <x-nav-link href="{{ route('user.security') }}" :active="request()->routeIs('user.security')" icon="shield">Keamanan Akun</x-nav-link>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="mt-8 border-t border-slate-100 pt-4">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 px-4 py-3 text-sm font-medium text-slate-600 transition-colors hover:bg-red-50 hover:text-red-600 rounded-lg group">
                    <svg class="w-5 h-5 group-hover:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    <div class="lg:pl-64 flex flex-col min-h-screen transition-all duration-300">
        
        <header class="sticky top-0 z-30 flex items-center justify-between px-4 py-3 bg-white/80 backdrop-blur-md border-b border-slate-200 sm:px-6 lg:px-8">
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-slate-600 rounded-lg lg:hidden hover:bg-slate-100 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            
            <div class="flex items-center gap-4">
                <h2 class="text-lg font-semibold text-slate-800 hidden sm:block truncate max-w-xs">{{ $title ?? 'Dashboard' }}</h2>
            </div>
            
            <div class="flex items-center gap-4">
                @if(auth()->user()->role === 'user')
                <a href="{{ route('user.wallet') }}" class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 rounded-full transition-colors group">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span class="text-xs font-bold text-indigo-700">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</span>
                </a>
                @endif
                
                <div class="flex items-center gap-3 pl-3 border-l border-slate-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-slate-700 leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-500 capitalize mt-1 leading-none">{{ auth()->user()->role }}</p>
                    </div>
                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
    </div>

    @if(auth()->check() && auth()->user()->role === 'user')
        @livewire('user.support-widget')
    @endif

</body>
</html>