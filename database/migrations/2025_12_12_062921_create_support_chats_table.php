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
    // Tabel 1: Room Chat (Satu User punya satu Room Support)
    Schema::create('support_rooms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // User yang bertanya
        $table->boolean('has_unread_admin')->default(false); // Notif buat Admin
        $table->boolean('has_unread_user')->default(false);  // Notif buat User
        $table->timestamps();
    });

    // Tabel 2: Isi Pesan
    Schema::create('support_messages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('support_room_id')->constrained()->cascadeOnDelete();
        $table->foreignId('sender_id')->constrained('users'); // Pengirim (Bisa User / Admin)
        $table->text('message');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('support_messages');
    Schema::dropIfExists('support_rooms');
}
};
