<div class="min-h-screen bg-gray-50 pb-16 lg:pb-8" x-data="{ activeTab: 'chat' }" wire:poll.3000ms>
    
    <div class="bg-white/95 backdrop-blur-sm border-b border-gray-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.transactions') }}" 
                       class="p-2 -ml-2 text-gray-400 hover:text-indigo-600 hover:bg-gray-50 rounded-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <div class="leading-tight">
                        <h1 class="text-base font-bold text-gray-800">Transaksi #{{ $transaction->code }}</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide shadow-sm
                    @if($transaction->status == 'completed') bg-emerald-100 text-emerald-700
                    @elseif(in_array($transaction->status, ['pending', 'verification'])) bg-amber-100 text-amber-700
                    @elseif($transaction->status == 'paid') bg-indigo-100 text-indigo-700
                    @else bg-blue-100 text-blue-700 @endif">
                    {{ $transaction->status == 'verification' ? 'Cek Admin' : $transaction->status }}
                </span>
            </div>
        </div>
        
        <div class="md:hidden border-t border-gray-100 flex justify-around text-sm font-medium">
            <button @click="activeTab = 'chat'" :class="{'text-indigo-600 border-b-2 border-indigo-600': activeTab === 'chat', 'text-gray-500': activeTab !== 'chat'}" class="flex-1 py-3 transition-colors">Chat</button>
            <button @click="activeTab = 'status'" :class="{'text-indigo-600 border-b-2 border-indigo-600': activeTab === 'status', 'text-gray-500': activeTab !== 'status'}" class="flex-1 py-3 transition-colors">Aksi</button>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        
        <div class="mb-8 hidden md:block">
            @php
                $steps = ['pending', 'paid', 'sent', 'completed'];
                $statusMap = $transaction->status == 'verification' ? 'pending' : $transaction->status;
                $currentIdx = array_search($statusMap, $steps);
                $labels = ['Bayar', 'Proses', 'Dikirim', 'Selesai'];
            @endphp
            <div class="relative flex items-center justify-between w-full max-w-4xl mx-auto">
                <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-0.5 bg-gray-200 -z-10"></div>
                @foreach($steps as $index => $step)
                    @php $isActive = $index <= $currentIdx; @endphp
                    <div class="flex flex-col items-center bg-gray-50 px-2">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 transition-all
                            {{ $isActive ? 'bg-indigo-600 border-indigo-600 text-white shadow-md' : 'bg-white border-gray-300 text-gray-400' }}">
                            @if($index < $currentIdx) 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>
                        <span class="mt-2 text-xs font-medium {{ $isActive ? 'text-indigo-600' : 'text-gray-400' }}">
                            {{ $labels[$index] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:h-[calc(100vh-10rem)]">
            
            <div class="lg:col-span-2 flex flex-col bg-white rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 overflow-hidden h-[600px] lg:h-auto relative"
                 x-show="activeTab === 'chat' || window.innerWidth >= 1024"
                 :class="{'w-full': activeTab === 'chat' && window.innerWidth < 1024}">
                
                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-white scroll-smooth" id="chat-container">
                    @foreach($transaction->messages as $msg)
                        @if($msg->is_system)
                            <div class="flex justify-center py-2">
                                <span class="bg-gray-100 text-gray-500 text-[10px] font-bold px-3 py-1 rounded-full text-center">
                                    🔔 {{ $msg->message }}
                                </span>
                            </div>
                        @else
                            @php $isMe = $msg->user_id == auth()->id(); @endphp
                            <div class="flex w-full {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                <div class="flex flex-col max-w-[80%] md:max-w-[70%]">
                                    <div class="relative px-4 py-3 text-sm 
                                        {{ $isMe ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-sm shadow-md shadow-indigo-200' : 'bg-gray-100 text-gray-800 rounded-2xl rounded-tl-sm' }}">
                                        @if(!$isMe)
                                            <div class="mb-1 pb-1 border-b border-gray-200/50 w-fit">
                                                <span class="text-[10px] font-bold text-gray-500">
                                                    {{ $msg->user->name }}
                                                    @if($msg->user_id == $transaction->buyer_id)
                                                        <span class="text-indigo-500 font-medium">(Pembeli)</span>
                                                    @elseif($msg->user_id == $transaction->seller_id)
                                                        <span class="text-emerald-500 font-medium">(Penjual)</span>
                                                    @elseif($msg->user->role == 'admin')
                                                        <span class="text-red-500 font-medium">(Admin)</span>
                                                    @endif
                                                </span>
                                            </div>
                                        @endif
                                        <p class="whitespace-pre-wrap leading-relaxed">{{ $msg->message }}</p>
                                        @if($msg->attachment)
                                            <a href="{{ asset('storage/'.$msg->attachment) }}" target="_blank" class="mt-2 flex items-center gap-2 p-2 rounded-lg {{ $isMe ? 'bg-white/20 text-white hover:bg-white/30' : 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-200' }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                <span class="text-xs font-medium">Lihat Lampiran</span>
                                            </a>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-gray-300 mt-1 {{ $isMe ? 'text-right' : 'text-left' }}">{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="p-3 bg-white border-t border-gray-100 sticky bottom-0 z-10">
                    @if ($attachment)
                        <div class="flex items-center gap-3 p-2 mb-2 bg-indigo-50 border border-indigo-100 rounded-lg shadow-sm">
                            <div class="flex-shrink-0">
                                @if (in_array($attachment->guessExtension(), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <img src="{{ $attachment->temporaryUrl() }}" class="w-10 h-10 object-cover rounded-md border border-indigo-200">
                                @else
                                    <div class="w-10 h-10 flex items-center justify-center bg-white rounded-md border border-indigo-200 text-indigo-500">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-gray-700 truncate">{{ $attachment->getClientOriginalName() }}</p>
                                <button type="button" wire:click="$set('attachment', null)" class="text-[10px] text-red-500 hover:underline">Hapus</button>
                            </div>
                        </div>
                    @endif

                    <form wire:submit.prevent="sendMessage" class="flex items-end gap-2">
                        <label class="cursor-pointer p-2.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-full transition-colors flex items-center justify-center">
                            <input type="file" wire:model="attachment" class="hidden">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </label>
                        <div class="flex-1 relative">
                            <input wire:model="newMessage" type="text" placeholder="Ketik pesan..." 
                                class="w-full py-3 px-5 bg-gray-50 border-0 text-gray-800 rounded-full text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all placeholder-gray-400">
                        </div>
                        <button type="submit" class="p-3 bg-indigo-600 text-white rounded-full shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all active:scale-95 disabled:opacity-50">
                            <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="space-y-6" x-show="activeTab === 'status' || window.innerWidth >= 1024">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-800 text-sm mb-4 border-b border-gray-50 pb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Rincian Transaksi
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Harga:</span>
                            <span class="font-medium">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Fee:</span>
                            <span class="font-medium text-red-500">Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-gray-100">
                            <span class="font-bold text-gray-900">TOTAL</span>
                            <span class="font-bold text-indigo-600 text-base">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                {{-- 1. PENDING (Menunggu Pembayaran) --}}
                @if($transaction->status == 'pending')
                    @if(auth()->id() == $transaction->buyer_id)
                        
                        <div class="bg-white p-6 rounded-2xl shadow-md border border-amber-200 relative overflow-hidden" 
                             x-data="{ activeMethod: 0 }">
                            
                            <div class="absolute top-0 left-0 w-full h-1 bg-amber-400"></div>
                            
                            <h3 class="font-bold text-amber-700 mb-4 text-sm flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                  <path d="M4.5 3.75a3 3 0 00-3 3v.75h21v-.75a3 3 0 00-3-3h-15z" />
                                  <path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 003 3h15a3 3 0 003-3v-7.5zm-18 3.75a.75.75 0 01.75-.75h6a.75.75 0 010 1.5h-6a.75.75 0 01-.75-.75zm.75 2.25a.75.75 0 000 1.5h3a.75.75 0 000-1.5h-3z" clip-rule="evenodd" />
                                </svg>
                                Pilih Metode Bayar
                            </h3>

                            @if(count($paymentMethods) > 0)
                                <div class="flex flex-wrap gap-2 bg-gray-100 p-1.5 rounded-lg mb-4">
                                    @foreach($paymentMethods as $index => $method)
                                        <button @click="activeMethod = {{ $index }}" 
                                            :class="activeMethod === {{ $index }} ? 'bg-white text-gray-800 shadow-sm ring-1 ring-gray-200' : 'text-gray-500 hover:text-gray-700'"
                                            class="flex-1 min-w-[80px] py-1.5 px-2 text-xs font-bold rounded-md transition-all flex items-center justify-center gap-1.5">
                                            @if($method['type'] === 'qris')
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-amber-600"><path d="M3 3h6v6H3V3zm2 2v2h2V5H5zm8-2h6v6h-6V3zm2 2v2h2V5h-2zM3 13h6v6H3v-6zm2 2v2h2v-2H5zm13-2h3v2h-3v-2zm-3 2h3v2h-3v-2zm3 3h3v3h-3v-3zm-6 3h3v3h-3v-3zm3-3h3v3h-3v-3zm-3-3h3v3h-3v-3z" /></svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-amber-600"><path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 004.25 22.5h15.5a1.875 1.875 0 001.865-2.071l-1.263-12a1.875 1.875 0 00-1.865-1.679H16.5V6a4.5 4.5 0 10-9 0zM12 3a3 3 0 00-3 3v.75h6V6a3 3 0 00-3-3zm-3 8.25a3 3 0 106 0v-.75a.75.75 0 011.5 0v.75a4.5 4.5 0 11-9 0v-.75a.75.75 0 011.5 0v.75z" clip-rule="evenodd" /></svg>
                                            @endif
                                            {{ $method['bank_name'] }}
                                        </button>
                                    @endforeach
                                </div>

                                @foreach($paymentMethods as $index => $method)
                                    <div x-show="activeMethod === {{ $index }}" class="space-y-3 mb-4 transition-all animate-fade-in-down" style="display: none;">
                                        
                                        @if($method['type'] === 'bank')
                                            <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl space-y-1">
                                                <p class="text-[10px] text-gray-400 uppercase tracking-wider font-bold">Transfer ke {{ $method['bank_name'] }}</p>
                                                <div class="flex items-center justify-between">
                                                    <p class="text-xl font-mono font-bold text-gray-800 tracking-wide select-all">{{ $method['account_number'] }}</p>
                                                    <button onclick="navigator.clipboard.writeText('{{ $method['account_number'] }}')" class="text-xs text-indigo-500 font-semibold hover:underline">Salin</button>
                                                </div>
                                                <p class="text-xs text-gray-500">a.n. {{ $method['account_name'] }}</p>
                                            </div>
                                        @elseif($method['type'] === 'qris')
                                            <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex flex-col items-center justify-center">
                                                <div class="w-48 h-48 bg-white p-2 rounded-lg shadow-sm border border-gray-200">
                                                    @if(isset($method['qris_path']) && $method['qris_path'])
                                                        <img src="{{ Storage::url($method['qris_path']) }}" alt="QRIS" class="w-full h-full object-contain rounded-md">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">QRIS Image Not Found</div>
                                                    @endif
                                                </div>
                                                <p class="text-xs font-bold text-gray-700 mt-3">Scan QRIS {{ $method['bank_name'] }}</p>
                                                <p class="text-[10px] text-gray-500">Gunakan GoPay, OVO, Dana, ShopeePay dll</p>
                                            </div>
                                        @endif

                                        <div class="bg-amber-50 border border-amber-100 rounded-lg p-3 flex gap-2 items-start">
                                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            <p class="text-xs text-amber-800 font-medium leading-relaxed">
                                                Mohon transfer tepat <strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong> (termasuk kode unik jika ada). Upload bukti transfer di chat sebelum konfirmasi.
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="p-4 text-center text-gray-500 text-xs bg-gray-50 rounded-xl">
                                    Belum ada metode pembayaran yang tersedia. Hubungi Admin.
                                </div>
                            @endif

                            <button wire:click="markAsPaid" 
                                wire:confirm="Pastikan bukti transfer sudah dikirim di chat sebelum konfirmasi. Lanjut?"
                                class="w-full bg-amber-500 text-white py-3 rounded-xl text-sm font-bold hover:bg-amber-600 transition-colors shadow-lg shadow-amber-200">
                                Konfirmasi Pembayaran
                            </button>
                        </div>

                    @else
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 text-center">
                            <p class="text-xs text-gray-500 italic">Menunggu Pembeli melakukan pembayaran.</p>
                        </div>
                    @endif
                @endif
                
                {{-- 2. VERIFICATION --}}
                @if($transaction->status == 'verification')
                    <div class="bg-amber-50 p-5 rounded-2xl border border-amber-100 text-center">
                        <div class="flex justify-center mb-3">
                            <div class="p-3 bg-amber-100 rounded-full">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <h3 class="font-bold text-amber-800 text-sm">Verifikasi Admin</h3>
                        <p class="text-xs text-amber-700 mt-1">Mengecek mutasi dana...</p>
                        @if(auth()->user()->role === 'admin') 
                            <button wire:click="adminApprovePayment" class="mt-3 w-full bg-emerald-600 text-white py-2 rounded-lg text-xs font-bold">Terima Dana</button>
                        @endif
                    </div>
                @endif
                
                {{-- 3. PAID --}}
                @if($transaction->status == 'paid')
                    @if(auth()->user()->role !== 'admin')
                        @if(auth()->id() == $transaction->seller_id)
                            <div class="bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-700 text-white">
                                <h3 class="font-bold text-emerald-400 mb-3 text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Kirim Data Produk
                                </h3>
                                
                                <p class="text-[10px] text-red-500 font-medium mb-2">Hanya Penjual dan Pembeli yang bisa melihat kotak ini</p>
                                
                                <textarea wire:model="product_data_input" rows="4" 
                                    class="w-full text-xs rounded-lg border-gray-600 bg-gray-700 text-white placeholder-gray-500 p-3 mb-3 focus:ring-emerald-500 focus:border-emerald-500" placeholder="Akun/Password/Link..."></textarea>
                                <button wire:click="sellerSendData" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-2.5 rounded-lg text-sm font-bold transition-colors">Kirim Data</button>
                            </div>
                        @else
                            <div class="p-4 bg-indigo-50 border border-indigo-100 rounded-xl text-center">
                                <p class="text-xs text-indigo-700 font-medium">Dana Aman. Menunggu Penjual.</p>
                            </div>
                        @endif
                    @endif
                @endif

                {{-- 4. SENT / COMPLETED --}}
                @if($transaction->status == 'sent' || $transaction->status == 'completed')
                    
                    {{-- KOTAK RAHASIA (UPDATED: Label Merah & Posisi Bawah) --}}
                    @if(auth()->user()->role !== 'admin' && $transaction->product_data)
                        <div class="bg-gray-800 p-6 rounded-2xl shadow-lg border border-gray-700 text-white mb-4" x-data="{ isEditing: false }">
                            <div class="mb-3">
                                <h3 class="font-bold text-emerald-400 text-sm flex items-center gap-2 mb-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Kotak Rahasia (Data Produk)
                                </h3>
                                <p class="text-[10px] text-red-500 font-medium">
                                    Hanya penjual dan pembeli yang bisa melihat!
                                </p>
                            </div>

                            <div x-show="!isEditing">
                                <div class="bg-gray-900/50 p-4 rounded-xl border border-gray-600 font-mono text-xs select-all whitespace-pre-wrap leading-relaxed">
                                    {{ $transaction->product_data }}
                                </div>
                                <div class="flex justify-between items-center mt-2">
                                    <p class="text-[10px] text-gray-400 italic">Data ini aman & terenkripsi.</p>
                                    
                                    @if(auth()->id() == $transaction->seller_id && $transaction->status !== 'completed')
                                        <button @click="isEditing = true; $wire.set('product_data_input', @js($transaction->product_data))" 
                                                class="text-xs text-indigo-400 hover:text-indigo-300 underline flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            Edit Data
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div x-show="isEditing" style="display: none;">
                                <textarea wire:model="product_data_input" rows="4" class="w-full text-xs rounded-lg border-gray-600 bg-gray-700 text-white placeholder-gray-500 p-3 mb-3 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                                <div class="flex gap-2 justify-end">
                                    <button @click="isEditing = false" class="text-xs text-gray-400 hover:text-white px-3 py-2">Batal</button>
                                    <button wire:click="sellerSendData" @click="isEditing = false" class="bg-emerald-600 hover:bg-emerald-500 text-white py-2 px-4 rounded-lg text-xs font-bold transition-colors">Simpan Perubahan</button>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($transaction->status == 'sent' && auth()->id() == $transaction->buyer_id)
                        <div class="bg-white p-5 rounded-2xl shadow-md border border-blue-200">
                            <h3 class="font-bold text-blue-800 mb-3 text-sm">Cek Pesanan</h3>
                            <p class="text-xs text-gray-600 mb-4">Cek data di chat/lampiran/kotak rahasia. Selesaikan jika sesuai.</p>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="buyerComplain" class="py-2.5 border border-red-200 text-red-600 rounded-lg text-xs font-bold hover:bg-red-50">Komplain</button>
                                <button wire:click="buyerConfirm" class="py-2.5 bg-green-600 text-white rounded-lg text-xs font-bold hover:bg-green-700">Selesai</button>
                            </div>
                        </div>
                    @endif
                @endif
                
                @if($transaction->status == 'completed')
                    <div class="bg-green-50 p-5 rounded-2xl border border-green-200 text-center">
                        <span class="text-2xl">✅</span>
                        <h3 class="font-bold text-green-800 text-sm mt-2">Transaksi Berhasil</h3>
                    </div>
                @endif

            </div>
        </div>
        
        <script>
            document.addEventListener('livewire:init', () => {
                const container = document.getElementById('chat-container');
                const scrollToBottom = () => { if(container) container.scrollTop = container.scrollHeight; }
                scrollToBottom();
                Livewire.on('scroll-bottom', scrollToBottom);
            });
        </script>
    </div>
</div>