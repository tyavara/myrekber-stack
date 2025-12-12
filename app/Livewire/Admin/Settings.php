<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.app')]
#[Title('System Settings')]
class Settings extends Component
{
    public $admin_fee;
    public $payment_instructions;

    public function mount()
    {
        // Ambil data dari database, default fee 5% jika belum diset
        $this->admin_fee = Setting::where('key', 'admin_fee')->value('value') ?? 5;
        
        // Default instruksi kosong
        $this->payment_instructions = Setting::where('key', 'payment_info')->value('value') ?? '';
    }

    public function save()
    {
        $this->validate([
            'admin_fee' => 'required|numeric|min:0|max:100',
            'payment_instructions' => 'required|string',
        ]);

        // Simpan atau Update
        Setting::updateOrCreate(
            ['key' => 'admin_fee'],
            ['value' => $this->admin_fee]
        );

        Setting::updateOrCreate(
            ['key' => 'payment_info'],
            ['value' => $this->payment_instructions]
        );

        session()->flash('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}