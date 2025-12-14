<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// --- AUTH COMPONENTS ---
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\TwoFactorChallenge; // Input Kode OTP
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;

// --- USER COMPONENTS ---
use App\Livewire\User\Dashboard as UserDashboard;
use App\Livewire\User\TransactionHistory;
use App\Livewire\User\Wallet;
use App\Livewire\User\SecuritySettings;
use App\Livewire\User\Profile;

// --- ADMIN COMPONENTS ---
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Users;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Withdrawals as AdminWithdrawals;
use App\Livewire\Admin\SupportCenter;

// --- SHARED COMPONENTS ---
use App\Livewire\Transaction\Create;
use App\Livewire\Transaction\Show;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. PUBLIC ROUTES (Bisa diakses siapa saja)
// ====================================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/cara-kerja', 'how-it-works')->name('cara-kerja');


// ====================================================
// 2. GUEST ROUTES (Hanya untuk yang BELUM login)
// ====================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request'); 
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});


// ====================================================
// 3. AUTHENTICATED ROUTES (Hanya untuk yang SUDAH login)
// ====================================================
Route::middleware('auth')->group(function () {

    // --------------------------------------------------------
    // A. 2FA CHALLENGE (PENTING: Harus di sini)
    // --------------------------------------------------------
    // Route ini harus bisa diakses user yang sudah login tapi belum input OTP.
    // Jangan masukkan ini ke dalam middleware '2fa.required'!
    Route::get('/login/challenge', TwoFactorChallenge::class)->name('login.challenge');


    // --------------------------------------------------------
    // B. EMAIL VERIFICATION
    // --------------------------------------------------------
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect()->route('dashboard');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Link verifikasi baru telah dikirim!');
    })->middleware('throttle:6,1')->name('verification.send');


    // --------------------------------------------------------
    // C. LOGIC PENGARAH (REDIRECTOR) & LOGOUT
    // --------------------------------------------------------
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    })->name('dashboard');

    Route::post('/logout', function () {
        // Hapus session 2FA saat logout
        session()->forget('2fa_verified');
        
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    })->name('logout');


    // --------------------------------------------------------
    // D. USER ROUTES (DILINDUNGI VERIFIED & 2FA)
    // --------------------------------------------------------
    // Middleware 'verified': Wajib verifikasi email
    // Middleware '2fa.required': Wajib input OTP (jika 2FA aktif)
    
    Route::middleware(['verified', '2fa.required'])->group(function () {
        
        // Dashboard & Menu Utama
        Route::get('/user/dashboard', UserDashboard::class)->name('user.dashboard');
        Route::get('/user/transactions', TransactionHistory::class)->name('user.transactions');
        Route::get('/user/wallet', Wallet::class)->name('user.wallet');
        
        // Pengaturan Akun
        Route::get('/user/security', SecuritySettings::class)->name('user.security');
        Route::get('/user/profile', Profile::class)->name('profile.show');
        
        // Fitur Transaksi Rekber
        Route::get('/transaction/create', Create::class)->name('transaction.create');
        Route::get('/transaction/{code}', Show::class)->name('transaction.show');
    });


    // --------------------------------------------------------
    // E. ADMIN ROUTES
    // --------------------------------------------------------
    Route::middleware(['admin', '2fa.required'])->prefix('admin')->group(function () {
        Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
        Route::get('/withdrawals', AdminWithdrawals::class)->name('admin.withdrawals');
        Route::get('/users', Users::class)->name('users');
        Route::get('/settings', Settings::class)->name('admin.settings');
        Route::get('/support', SupportCenter::class)->name('admin.support');
    });

});