<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\SupportRoom;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;

class SupportWidget extends Component
{
    public $isOpen = false;
    public $newMessage = '';
    public $room;

    public function mount()
    {
        // Cari atau buat Room untuk user ini
        $this->room = SupportRoom::firstOrCreate(['user_id' => Auth::id()]);
    }

    public function toggleChat()
    {
        $this->isOpen = !$this->isOpen;
        
        if($this->isOpen) {
            // Tandai sudah dibaca user
            $this->room->update(['has_unread_user' => false]);
            $this->dispatch('scroll-bottom');
        }
    }

    public function sendMessage()
    {
        $this->validate(['newMessage' => 'required|string|max:1000']);

        SupportMessage::create([
            'support_room_id' => $this->room->id,
            'sender_id' => Auth::id(),
            'message' => $this->newMessage
        ]);

        // Notifikasi ke Admin
        $this->room->update(['has_unread_admin' => true, 'updated_at' => now()]);

        $this->newMessage = '';
        $this->dispatch('scroll-bottom');
    }

    public function render()
    {
        // Ambil pesan terbaru
        $messages = $this->room->messages()->with('sender')->latest()->take(50)->get()->sortBy('created_at');

        return view('livewire.user.support-widget', [
            'messages' => $messages
        ]);
    }
}