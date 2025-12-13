<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads; // Wajib untuk upload
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class Settings extends Component
{
    use WithFileUploads;

    // --- Settings Biaya ---
    public $fee_type = 'percentage'; 
    public $fee_value = 0;           
    public $scaling_nominal = 0;     
    public $scaling_threshold = 0;   

    // --- Settings Pembayaran ---
    public $payment_methods = [];

    public function mount()
    {
        // Load settings dari DB
        $this->fee_type = Setting::where('key', 'admin_fee_type')->value('value') ?? 'percentage';
        $this->fee_value = Setting::where('key', 'admin_fee_value')->value('value') ?? 0;
        $this->scaling_nominal = Setting::where('key', 'admin_scaling_nominal')->value('value') ?? 0;
        $this->scaling_threshold = Setting::where('key', 'admin_scaling_threshold')->value('value') ?? 1000000;

        $payments = Setting::where('key', 'payment_methods')->value('value');
        
        // Decode JSON ke array
        $this->payment_methods = $payments ? json_decode($payments, true) : [];
    }

    public function addPaymentMethod()
    {
        $this->payment_methods[] = [
            'type' => 'bank', 
            'bank_name' => '',
            'account_number' => '',
            'account_name' => '',
            'is_active' => true,
            'qris_path' => null,
            // 'new_qris' akan otomatis ditambahkan oleh Livewire saat upload
        ];
    }

    public function removePaymentMethod($index)
    {
        // Hapus file QRIS jika ada sebelum menghapus item
        if (isset($this->payment_methods[$index]['qris_path']) && $this->payment_methods[$index]['qris_path']) {
            Storage::disk('public')->delete($this->payment_methods[$index]['qris_path']);
        }

        unset($this->payment_methods[$index]);
        $this->payment_methods = array_values($this->payment_methods);
    }

    public function save()
    {
        $this->validate([
            'fee_type' => 'required',
            'fee_value' => 'numeric|min:0',
            // Validasi file upload di dalam array
            'payment_methods.*.new_qris' => 'nullable|image|max:1024', 
            'payment_methods.*.bank_name' => 'required',
        ]);

        // PROSES UPLOAD QRIS
        foreach ($this->payment_methods as $key => $method) {
            // Cek apakah ada file baru yang diupload
            if (isset($method['new_qris']) && $method['new_qris']) {
                // Hapus file lama jika ada
                if (isset($method['qris_path']) && $method['qris_path']) {
                    Storage::disk('public')->delete($method['qris_path']);
                }

                // Simpan file baru
                $path = $method['new_qris']->store('qris-images', 'public');
                $this->payment_methods[$key]['qris_path'] = $path;
                
                // Hapus temporary object agar bisa di-json_encode
                unset($this->payment_methods[$key]['new_qris']);
            }
        }

        // Simpan Logika Biaya
        Setting::updateOrCreate(['key' => 'admin_fee_type'], ['value' => $this->fee_type]);
        Setting::updateOrCreate(['key' => 'admin_fee_value'], ['value' => $this->fee_value]);
        Setting::updateOrCreate(['key' => 'admin_scaling_nominal'], ['value' => $this->scaling_nominal]);
        Setting::updateOrCreate(['key' => 'admin_scaling_threshold'], ['value' => $this->scaling_threshold]);

        // Simpan Metode Pembayaran (Array ke JSON)
        Setting::updateOrCreate(['key' => 'payment_methods'], ['value' => json_encode($this->payment_methods)]);

        session()->flash('message', 'Pengaturan sistem berhasil disimpan!');
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}