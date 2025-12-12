<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaction_messages', function (Blueprint $table) {
            // Ubah kolom user_id menjadi nullable (mengizinkan NULL)
            // Jika Anda menggunakan Foreign Key, ini juga harus diubah
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaction_messages', function (Blueprint $table) {
            // Kembalikan ke not null (jika dibutuhkan, tapi tidak disarankan untuk sistem pesan)
            // Hapus .nullable()
            $table->foreignId('user_id')->nullable(false)->change(); 
        });
    }
};;
