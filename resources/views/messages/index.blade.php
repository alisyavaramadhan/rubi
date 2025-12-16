<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">
            Pesan Pribadi
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                    <h3 class="font-bold text-lg text-slate-800">Percakapan Anda</h3>
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">
                        {{ $conversations->count() }} Percakapan
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @if($conversations->count() > 0)
                        @foreach($conversations as $userId => $messages)
                            @php
                                $otherUser = $messages->first()->sender_id === auth()->id() 
                                    ? $messages->first()->receiver 
                                    : $messages->first()->sender;
                                $lastMessage = $messages->first();
                                $unreadCount = $messages->where('receiver_id', auth()->id())
                                    ->whereNull('read_at')
                                    ->count();
                            @endphp
                            <a href="{{ route('messages.show', $otherUser) }}" 
                               class="block p-5 hover:bg-slate-50 transition duration-200 group {{ $unreadCount > 0 ? 'bg-blue-50/40' : '' }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4 overflow-hidden">
                                        <div class="relative flex-shrink-0">
                                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white text-xl font-bold shadow-sm">
                                                {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                                            </div>
                                            @if($unreadCount > 0)
                                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 border-2 border-white rounded-full flex items-center justify-center text-[10px] text-white font-bold">
                                                    {{ $unreadCount }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-baseline gap-2">
                                                <h4 class="font-bold text-slate-900 group-hover:text-blue-600 transition truncate">{{ $otherUser->name }}</h4>
                                                <span class="text-xs text-slate-400 whitespace-nowrap">{{ $lastMessage->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-sm mt-0.5 truncate {{ $unreadCount > 0 ? 'font-bold text-slate-800' : 'text-slate-500' }}">
                                                @if($lastMessage->sender_id === auth()->id())
                                                    <span class="text-slate-400 font-normal mr-1">Anda:</span>
                                                @endif
                                                {{ Str::limit($lastMessage->body, 60) }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="ml-4 flex-shrink-0 text-slate-300 group-hover:text-blue-500 transition-transform group-hover:translate-x-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="text-center py-20">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Belum ada pesan</h3>
                            <p class="text-slate-500 max-w-xs mx-auto mb-6">Mulai percakapan dengan mengunjungi profil pengguna lain.</p>
                            <a href="{{ route('search.index', ['type' => 'users']) }}" class="inline-block px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow-sm">
                                Cari Teman
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>