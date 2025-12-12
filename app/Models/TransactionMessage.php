<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionMessage extends Model
{
    // Izinkan semua kolom diisi
    protected $guarded = [];

    // Relasi: Pesan ini milik User siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Pesan ini milik Transaksi yang mana?
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}