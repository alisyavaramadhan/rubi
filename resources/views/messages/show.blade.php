<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('messages.index') }}" class="p-1 rounded-full hover:bg-slate-200 transition text-slate-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-bold text-lg text-slate-800 leading-tight">{{ $user->name }}</h2>
                    <a href="{{ route('profile.show', $user) }}" class="text-xs text-blue-600 hover:underline">Lihat Profil</a>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-6 h-[calc(100vh-140px)] flex flex-col">
        <div class="bg-white flex-1 overflow-hidden shadow-sm sm:rounded-t-2xl border border-slate-200 flex flex-col">
            
            <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50" id="messages-container">
                @if($messages->count() > 0)
                    @foreach($messages as $message)
                        <div class="flex w-full {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%] {{ $message->sender_id === auth()->id() 
                                ? 'bg-blue-600 text-white rounded-l-2xl rounded-tr-2xl rounded-br-none' 
                                : 'bg-white text-slate-800 border border-slate-200 rounded-r-2xl rounded-tl-2xl rounded-bl-none shadow-sm' }} 
                                px-5 py-3 relative group">
                                
                                <p class="text-sm leading-relaxed whitespace-pre-wrap">{{ $message->body }}</p>
                                
                                <div class="text-[10px] mt-1 text-right opacity-70 {{ $message->sender_id === auth()->id() ? 'text-blue-100' : 'text-slate-400' }}">
                                    {{ $message->created_at->format('H:i') }}
                                    @if($message->sender_id === auth()->id())
                                        <span class="ml-1 font-bold">{{ $message->read_at ? 'Read' : 'Sent' }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-50">
                        <div class="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <p class="text-sm font-medium">Belum ada riwayat pesan.<br>Kirim pesan pertama Anda!</p>
                    </div>
                @endif
            </div>

            <div class="bg-white border-t border-slate-200 p-4">
                <form method="POST" action="{{ route('messages.store', $user) }}" class="relative flex gap-2">
                    @csrf
                    <textarea name="body" 
                              id="body" 
                              rows="1"
                              required
                              placeholder="Ketik pesan..."
                              class="flex-1 rounded-xl border-slate-300 bg-slate-50 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/20 transition-all resize-none py-3 px-4 min-h-[48px] max-h-32"></textarea>
                    
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-xl transition shadow-lg shadow-blue-500/30 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
                @error('body')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    <script>
        const messageContainer = document.getElementById('messages-container');
        messageContainer.scrollTop = messageContainer.scrollHeight;

        setInterval(function() {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newContent = doc.getElementById('messages-container').innerHTML;
                    
                    if(messageContainer.innerHTML.length !== newContent.length) {
                        messageContainer.innerHTML = newContent;
                        messageContainer.scrollTop = messageContainer.scrollHeight;
                    }
                });
        }, 5000); 
    </script>
</x-app-layout>