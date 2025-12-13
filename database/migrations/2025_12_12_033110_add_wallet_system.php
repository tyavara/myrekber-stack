<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom saldo ke User
        Schema::table('users', function (Blueprint $table) {
            // Cek jika kolom belum ada agar aman saat refresh
            if (!Schema::hasColumn('users', 'balance')) {
                $table->decimal('balance', 15, 2)->default(0)->after('role');
            }
        });

        // 2. Buat tabel Penarikan Dana (Withdrawals)
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('bank_name');      // Nama Bank (BCA, BRI, dll)
            $table->string('account_number'); // No Rekening
            
            // PERBAIKAN: Ubah 'account_holder' menjadi 'account_name' agar sesuai codingan
            $table->string('account_name');   // Atas Nama
            
            $table->string('status')->default('pending'); // pending, completed, rejected
            $table->text('admin_note')->nullable(); // Catatan admin jika ditolak
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
        
        if (Schema::hasColumn('users', 'balance')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('balance');
            });
        }
    }
};