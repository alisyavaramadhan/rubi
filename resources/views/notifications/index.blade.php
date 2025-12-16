<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-2">
                Notifikasi
                @if($notifications->where('read', false)->count() > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full shadow-sm">{{ $notifications->where('read', false)->count() }}</span>
                @endif
            </h2>
            @if($notifications->where('read', false)->count() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold bg-white text-blue-600 border border-blue-200 hover:bg-blue-50 hover:border-blue-300 px-4 py-2 rounded-lg transition shadow-sm">
                        Tandai semua terbaca
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="divide-y divide-slate-100">
                    @forelse($notifications as $notification)
                        <a href="{{ $notification->action_url ?? '#' }}" class="block p-5 flex gap-4 transition duration-200 hover:bg-slate-50 {{ !$notification->read ? 'bg-blue-50/40' : '' }}">
                            
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center {{ !$notification->read ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-400' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                </div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-slate-800 {{ !$notification->read ? 'font-bold' : '' }}">
                                    {{ $notification->message }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>

                            @if(!$notification->read)
                                <div class="flex items-center self-center">
                                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit" class="w-3 h-3 bg-blue-500 rounded-full hover:scale-125 transition-transform" title="Tandai terbaca"></button>
                                    </form>
                                </div>
                            @endif
                        </a>
                    @empty
                        <div class="py-16 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada notifikasi saat ini.</p>
                        </div>
                    @endforelse
                </div>

                @if($notifications->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>