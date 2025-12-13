<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- AUTH ---
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\TwoFactorChallenge;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword; // <--- JANGAN LUPA IMPORT INI

// --- USER ---
use App\Livewire\User\Dashboard as UserDashboard;
use App\Livewire\User\TransactionHistory;
use App\Livewire\User\Wallet;
use App\Livewire\User\SecuritySettings;
use App\Livewire\User\Profile; // <--- TAMBAHAN IMPORT

// --- ADMIN ---
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Users;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Withdrawals as AdminWithdrawals;
use App\Livewire\Admin\SupportCenter;

// --- SHARED ---
use App\Livewire\Transaction\Create;
use App\Livewire\Transaction\Show;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. GUEST (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/login/challenge', TwoFactorChallenge::class)->name('login.challenge');
    // TAMBAHKAN ROUTE INI
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request'); 
    // TAMBAHKAN ROUTE INI (Wajib bernama password.reset)
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

// 2. AUTHENTICATED (Sudah Login)
Route::middleware('auth')->group(function () {

    // Redirect Root berdasarkan Role
    Route::get('/', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    });

    Route::post('/logout', function () {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    // --------------------------------------------------------
    // GROUP ROUTE USER
    // --------------------------------------------------------
    
    // A. Route yang BISA diakses TANPA 2FA
    Route::get('/user/security', SecuritySettings::class)->name('user.security');
    
    // TAMBAHAN: Route Edit Profil
    Route::get('/user/profile', Profile::class)->name('profile.show');

    // B. Route yang WAJIB 2FA
    Route::middleware(['2fa.required'])->group(function () {
        
        Route::get('/user/dashboard', UserDashboard::class)->name('user.dashboard');
        Route::get('/user/transactions', TransactionHistory::class)->name('user.transactions');
        Route::get('/user/wallet', Wallet::class)->name('user.wallet');
        
        // Fitur Transaksi
        Route::get('/transaction/create', Create::class)->name('transaction.create');
        Route::get('/transaction/{code}', Show::class)->name('transaction.show');
    });


    // --------------------------------------------------------
    // GROUP ROUTE ADMIN
    // --------------------------------------------------------
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
        Route::get('/withdrawals', AdminWithdrawals::class)->name('admin.withdrawals');
        Route::get('/users', Users::class)->name('users');
        Route::get('/settings', Settings::class)->name('admin.settings');
        Route::get('/support', SupportCenter::class)->name('admin.support');
    });

});