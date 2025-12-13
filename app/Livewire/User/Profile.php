<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads; // Import Wajib
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class Profile extends Component
{
    use WithFileUploads; // Gunakan Trait

    public $name;
    public $email;
    public $photo; // Properti untuk upload foto sementara

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $user = Auth::user();

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'email', 
                'max:255', 
                Rule::unique('users')->ignore($user->id),
            ],
            'photo' => ['nullable', 'image', 'max:1024'], // Validasi Foto Max 1MB
        ]);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        // Logika Simpan Foto
        if ($this->photo) {
            // Hapus foto lama jika ada (opsional, untuk hemat storage)
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            $data['avatar'] = $this->photo->store('avatars', 'public');
        }

        $user->update($data);

        session()->flash('message', 'Profil berhasil diperbarui.');
        
        // Reset input file setelah upload sukses
        $this->photo = null;
        
        return redirect()->route('profile.show'); 
    }

    public function render()
    {
        return view('livewire.user.profile')->layout('components.layouts.app', ['title' => 'Edit Profil']);
    }
}