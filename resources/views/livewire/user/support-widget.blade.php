<div class="fixed bottom-6 right-6 z-50 flex flex-col items-end" wire:poll.3000ms>

    <div x-data="{ show: @entangle('isOpen') }" 
         @open-support-chat.window="show = true; $wire.set('isOpen', true); setTimeout(() => { document.getElementById('support-chat-box').scrollTop = 9999; }, 200);"
         x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-10 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-10 scale-95"
         class="mb-4 bg-white w-[350px] max-w-[90vw] h-[500px] max-h-[80vh] rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden"
         style="display: none;">
        
        <div class="bg-indigo-600 p-4 flex justify-between items-center text-white shadow-md z-10">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-400 border-2 border-indigo-600 rounded-full"></span>
                </div>
                <div>
                    <h3 class="font-bold text-sm leading-tight">Admin Support</h3>
                    <p class="text-[10px] text-indigo-100 opacity-90">Siap membantu Anda</p>
                </div>
            </div>
            <button wire:click="toggleChat" class="text-white/80 hover:text-white p-1 hover:bg-white/10 rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50 scroll-smooth" id="support-chat-box">
            <p class="text-center text-xs text-slate-400 my-4 bg-slate-100 py-1 px-3 rounded-full mx-auto w-fit">
                Mulai percakapan dengan Admin
            </p>
            
            @foreach($messages as $msg)
                <div class="flex w-full {{ $msg->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] px-3 py-2 rounded-xl text-sm shadow-sm
                        {{ $msg->sender_id == auth()->id() 
                            ? 'bg-indigo-600 text-white rounded-br-none' 
                            : 'bg-white text-slate-700 border border-slate-200 rounded-bl-none' }}">
                        {{ $msg->message }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="p-3 bg-white border-t border-slate-100">
            <form wire:submit.prevent="sendMessage" class="flex gap-2 items-center">
                <input wire:model="newMessage" type="text" placeholder="Ketik pesan..." 
                    class="flex-1 bg-slate-50 border-slate-200 rounded-full px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all placeholder:text-slate-400">
                
                <button type="submit" 
                    class="bg-indigo-600 text-white p-2.5 rounded-full hover:bg-indigo-700 transition shadow-md flex-shrink-0 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <button wire:click="toggleChat" 
        class="group flex items-center justify-center w-14 h-14 bg-indigo-600 text-white rounded-full shadow-lg shadow-indigo-300/50 hover:bg-indigo-700 hover:scale-110 transition-all duration-300 relative z-50">
        
        <svg x-show="!$wire.isOpen" class="w-7 h-7 transform group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
        </svg>
        
        <svg x-show="$wire.isOpen" style="display: none;" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>

        @if($room && $room->has_unread_user)
            <span class="absolute top-0 right-0 block h-3.5 w-3.5 rounded-full ring-2 ring-white bg-red-500 animate-pulse"></span>
        @endif
    </button>

    <script>
        document.addEventListener('livewire:init', () => {
            
            const scrollToBottom = () => {
                const box = document.getElementById('support-chat-box');
                if (box) {
                    setTimeout(() => {
                        box.scrollTop = box.scrollHeight;
                    }, 100);
                }
            };

            // Dengar event dari backend saat pesan terkirim
            Livewire.on('scroll-bottom', () => { 
                scrollToBottom(); 
            });

            // Scroll saat widget pertama kali dibuka (Alpine Watch)
            Livewire.hook('element.init', ({ component, el }) => {
                if(component.name === 'user.support-widget') {
                    scrollToBottom();
                }
            });
        });
    </script>
</div>