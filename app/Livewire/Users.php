<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Users extends Component
{
    use WithPagination;

    public $search = '';
    
    // Properti untuk Form
    public $user_id, $name, $email, $role = 'user', $password;
    public $isEditMode = false;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Reset Form
    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->role = 'user';
        $this->password = '';
        $this->user_id = null;
        $this->isEditMode = false;
        $this->resetErrorBag();
    }

    // Buka Modal Tambah
    public function create()
    {
        $this->resetInputFields();
        $this->dispatch('open-modal'); // Trigger event ke AlpineJS
    }

    // Buka Modal Edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->user_id = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = ''; // Kosongkan password saat edit (opsional diisi)
        $this->isEditMode = true;
    
        $this->dispatch('open-modal');
    }

    // Simpan Data (Create/Update)
    public function store()
    {
        // Validasi
        $rules = [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $this->user_id,
            'role' => 'required|in:admin,user',
        ];

        // Password wajib jika create, opsional jika edit
        if (!$this->user_id) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        $this->validate($rules);

        // Siapkan Data
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        // Hanya update password jika diisi
        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->user_id], $data);

        $this->dispatch('close-modal');
        $this->resetInputFields();
        
        session()->flash('message', $this->user_id ? 'User berhasil diperbarui.' : 'User berhasil ditambahkan.');
    }

    // Hapus User
    public function delete($id)
    {
        if($id == auth()->id()) {
            session()->flash('error', 'Anda tidak bisa menghapus akun sendiri!');
            return;
        }

        User::find($id)->delete();
        session()->flash('message', 'User berhasil dihapus.');
    }

    public function render()
    {
        $query = User::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
        }

        $users = $query->latest()->paginate(10);
        $totalUsers = User::count();
        $activeUsers = User::whereNotNull('email_verified_at')->count();
        $pendingUsers = User::whereNull('email_verified_at')->count();

        return view('livewire.users', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'pendingUsers' => $pendingUsers,
        ]);
    }
}