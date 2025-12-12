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
    Schema::table('transactions', function (Blueprint $table) {
        // Cek dulu, hanya buat jika kolom belum ada
        if (!Schema::hasColumn('transactions', 'admin_fee')) {
            $table->unsignedBigInteger('admin_fee')->default(0)->after('amount');
        }

        if (!Schema::hasColumn('transactions', 'total_amount')) {
            $table->unsignedBigInteger('total_amount')->default(0)->after('admin_fee');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['admin_fee', 'total_amount']);
        });
    }
};