<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SupportRoom;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('Pusat Bantuan')]
class SupportCenter extends Component
{
    public $selectedRoomId;
    public $newMessage;

    public function selectRoom($id)
    {
        $this->selectedRoomId = $id;
        // Tandai sudah dibaca admin
        SupportRoom::where('id', $id)->update(['has_unread_admin' => false]);
        $this->dispatch('scroll-bottom');
    }

    public function sendMessage()
    {
        $this->validate(['newMessage' => 'required|string']);

        SupportMessage::create([
            'support_room_id' => $this->selectedRoomId,
            'sender_id' => Auth::id(), // Admin
            'message' => $this->newMessage
        ]);

        // Notif ke User
        SupportRoom::where('id', $this->selectedRoomId)->update([
            'has_unread_user' => true,
            'updated_at' => now() // Supaya naik ke paling atas
        ]);

        $this->newMessage = '';
        $this->dispatch('scroll-bottom');
    }

    public function render()
    {
        $rooms = SupportRoom::with('user')
            ->orderByDesc('has_unread_admin') // Yang belum dibaca paling atas
            ->orderByDesc('updated_at')
            ->get();

        $selectedRoom = $this->selectedRoomId 
            ? SupportRoom::with(['messages.sender', 'user'])->find($this->selectedRoomId) 
            : null;

        return view('livewire.admin.support-center', [
            'rooms' => $rooms,
            'activeChat' => $selectedRoom
        ]);
    }
}