<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected $guarded = [];

    public function room() { return $this->belongsTo(SupportRoom::class, 'support_room_id'); }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
}