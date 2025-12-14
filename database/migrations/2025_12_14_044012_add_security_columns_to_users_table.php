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
    Schema::table('users', function (Blueprint $table) {
        // Cek satu per satu, hanya buat jika BELUM ada
        
        if (!Schema::hasColumn('users', 'google2fa_secret')) {
            $table->text('google2fa_secret')->nullable()->after('password');
        }

        if (!Schema::hasColumn('users', 'google2fa_enabled_at')) {
            $table->timestamp('google2fa_enabled_at')->nullable()->after('password'); 
            // Note: after password/secret tergantung urutan, tapi aman ditaruh after password
        }

        if (!Schema::hasColumn('users', 'security_pin')) {
            $table->string('security_pin')->nullable()->after('password');
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google2fa_secret', 
                'google2fa_enabled_at', 
                'security_pin'
            ]);
        });
    }
};