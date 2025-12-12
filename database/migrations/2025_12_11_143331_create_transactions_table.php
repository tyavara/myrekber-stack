<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */// database/migrations/xxxx_create_transactions_table.php
public function up(): void
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique(); // Kode Transaksi (misal: TRX-001)
        $table->foreignId('buyer_id')->constrained('users');
        $table->foreignId('seller_id')->constrained('users');
        $table->decimal('amount', 15, 2); // Harga barang
        $table->decimal('total_amount', 15, 2); // Total transfer
        $table->text('description'); // Deskripsi barang
        // Status: pending, paid, sent, completed, cancelled, disputed
        $table->string('status')->default('pending'); 
        $table->timestamp('sent_at')->nullable(); // Waktu penjual kirim data
        $table->timestamps();
    });

    Schema::create('transaction_messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
        $table->foreignId('user_id')->constrained(); // Pengirim pesan
        $table->text('message')->nullable();
        $table->string('attachment')->nullable(); // Foto bukti/file
        $table->boolean('is_system')->default(false); // Pesan sistem (log status)
        $table->timestamps();
    });

    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique();
        $table->text('value');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
