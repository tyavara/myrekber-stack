<div class="h-[calc(100vh-8rem)] flex bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden" wire:poll.3000ms>
    
    <div class="w-full md:w-1/3 border-r border-slate-100 flex flex-col bg-slate-50">
        <div class="p-4 border-b border-slate-200 bg-white">
            <h2 class="font-bold text-slate-800">Inbox Pesan</h2>
        </div>
        
        <div class="flex-1 overflow-y-auto">
            @foreach($rooms as $room)
                <button wire:click="selectRoom({{ $room->id }})" 
                    class="w-full text-left p-4 hover:bg-white transition-colors border-b border-slate-100 flex items-center gap-3 relative
                    {{ $selectedRoomId == $room->id ? 'bg-white border-l-4 border-l-indigo-600 shadow-sm' : '' }}">
                    
                    <div class="relative">
                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">
                            {{ substr($room->user->name, 0, 1) }}
                        </div>
                        @if($room->has_unread_admin)
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
                        @endif
                    </div>
                    
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-baseline mb-1">
                            <h4 class="text-sm font-bold text-slate-800 truncate {{ $room->has_unread_admin ? 'font-extrabold' : '' }}">
                                {{ $room->user->name }}
                            </h4>
                            <span class="text-[10px] text-slate-400">{{ $room->updated_at->format('H:i') }}</span>
                        </div>
                        <p class="text-xs text-slate-500 truncate">
                            {{ $room->messages->last()->message ?? 'Belum ada pesan' }}
                        </p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <div class="hidden md:flex flex-col flex-1 bg-white relative">
        @if($activeChat)
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white shadow-sm z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ substr($activeChat->user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800">{{ $activeChat->user->name }}</h3>
                        <p class="text-xs text-slate-500">{{ $activeChat->user->email }}</p>
                    </div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50" id="admin-chat-box">
                @foreach($activeChat->messages as $msg)
                    <div class="flex w-full {{ $msg->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[70%]">
                            <div class="px-4 py-3 rounded-2xl text-sm shadow-sm
                                {{ $msg->sender_id == auth()->id() 
                                    ? 'bg-indigo-600 text-white rounded-tr-none' 
                                    : 'bg-white text-slate-800 border border-slate-200 rounded-tl-none' }}">
                                {{ $msg->message }}
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1 {{ $msg->sender_id == auth()->id() ? 'text-right' : 'text-left' }}">
                                {{ $msg->created_at->format('d M, H:i') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 bg-white border-t border-slate-100">
                <form wire:submit.prevent="sendMessage" class="flex gap-2">
                    <input wire:model="newMessage" type="text" placeholder="Balas pesan..." autofocus
                        class="flex-1 bg-slate-50 border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl font-bold transition">
                        Kirim
                    </button>
                </form>
            </div>

            <script>
                // Auto scroll logic for Admin
                document.addEventListener('livewire:initialized', () => {
                    const box = document.getElementById('admin-chat-box');
                    const scroll = () => { if(box) box.scrollTop = box.scrollHeight; }
                    Livewire.on('scroll-bottom', () => { setTimeout(scroll, 100); });
                    scroll(); // Initial scroll
                });
            </script>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-slate-300">
                <svg class="w-20 h-20 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <p class="text-lg font-medium">Pilih percakapan untuk melihat pesan.</p>
            </div>
        @endif
    </div>
</div>