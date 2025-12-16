<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight flex items-center gap-2">
            Moderation Queue
            @if($reports->where('status', 'pending')->count() > 0)
                <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full shadow-sm animate-pulse">{{ $reports->where('status', 'pending')->count() }} Pending</span>
            @endif
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-slate-200">
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800">Laporan Masuk</h3>
                    <div class="text-xs text-slate-500">Urutan: Terbaru</div>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($reports as $report)
                        @php
                            $targetUser = $report->reportable->user ?? null;
                            $isDeleted = !$report->reportable;
                        @endphp
                        <div class="p-6 hover:bg-slate-50 transition group">
                            <div class="flex flex-col lg:flex-row gap-6">
                                
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase border 
                                            {{ $report->status === 'pending' ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : '' }}
                                            {{ $report->status === 'reviewed' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                            {{ $report->status === 'resolved' ? 'bg-green-50 text-green-700 border-green-200' : '' }}
                                            {{ $report->status === 'dismissed' ? 'bg-slate-100 text-slate-600 border-slate-200' : '' }}">
                                            {{ ucfirst($report->status) }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-medium">{{ $report->created_at->diffForHumans() }}</span>
                                    </div>

                                    <div class="mb-4">
                                        <h4 class="font-bold text-slate-900 text-sm">
                                            Pelapor: <span class="text-blue-600">{{ $report->reporter->name }}</span>
                                        </h4>
                                        <h4 class="font-bold text-slate-900 text-sm mt-1">
                                            Alasan: <span class="text-red-600 bg-red-50 px-2 py-0.5 rounded">{{ $report->reason }}</span>
                                        </h4>
                                    </div>
                                    
                                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mb-4">
                                        <div class="text-xs font-bold text-slate-400 uppercase mb-2">Konten yang dilaporkan:</div>
                                        @if(!$isDeleted)
                                            <p class="text-sm text-slate-700 italic border-l-4 border-blue-300 pl-3 py-1">
                                                "{{ Str::limit(strip_tags($report->reportable->body ?? $report->reportable->title), 200) }}"
                                            </p>
                                            <div class="mt-3 flex items-center gap-4">
                                                <div class="text-xs text-slate-500">
                                                    Oleh: <span class="font-bold {{ $targetUser && $targetUser->banned_at ? 'text-red-500 line-through' : 'text-slate-800' }}">{{ $targetUser->name ?? 'Unknown' }}</span>
                                                </div>
                                                @if($report->reportable_type === 'App\Models\Thread')
                                                    <a href="{{ route('threads.show', $report->reportable->slug) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1">
                                                        Lihat Konteks <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                    </a>
                                                @elseif($report->reportable_type === 'App\Models\Post')
                                                    <a href="{{ route('threads.show', $report->reportable->thread->slug) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1">
                                                        Lihat Konteks <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                    </a>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-red-500 font-bold italic flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Konten telah dihapus
                                            </span>
                                        @endif
                                    </div>

                                    @if($report->description)
                                        <div class="text-xs text-slate-500">
                                            <span class="font-bold">Catatan Pelapor:</span> "{{ $report->description }}"
                                        </div>
                                    @endif
                                </div>

                                <div class="lg:w-72 flex-shrink-0 flex flex-col gap-4 border-l border-slate-100 lg:pl-6">
                                    
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status Laporan</label>
                                        <form method="POST" action="{{ route('reports.update', $report) }}">
                                            @csrf @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" 
                                                    class="w-full text-sm rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 cursor-pointer bg-slate-50">
                                                <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="reviewed" {{ $report->status === 'reviewed' ? 'selected' : '' }}>Sedang Ditinjau</option>
                                                <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Selesai (Valid)</option>
                                                <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Tolak (Invalid)</option>
                                            </select>
                                        </form>
                                    </div>

                                    <hr class="border-slate-100">

                                    <div class="space-y-2">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tindakan Eksekusi</label>
                                        
                                        @php
                                            $deleteAction = '#';
                                            if ($report->reportable) {
                                                if ($report->reportable_type === 'App\Models\Thread') {
                                                    $deleteAction = route('moderator.threads.destroy', $report->reportable->slug);
                                                } elseif ($report->reportable_type === 'App\Models\Post') {
                                                    $deleteAction = route('moderator.posts.destroy', $report->reportable->id);
                                                }
                                            }
                                        @endphp

                                        @if(!$isDeleted)
                                            <form method="POST" action="{{ $deleteAction }}" onsubmit="return confirm('Yakin ingin menghapus konten ini secara permanen?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-white border border-red-200 text-red-600 text-xs font-bold rounded-lg hover:bg-red-50 hover:border-red-300 transition shadow-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    Hapus Konten
                                                </button>
                                            </form>
                                        @else
                                            <button disabled class="w-full px-4 py-2 bg-slate-100 border border-slate-200 text-slate-400 text-xs font-bold rounded-lg cursor-not-allowed">
                                                Konten Sudah Dihapus
                                            </button>
                                        @endif

                                        @if($targetUser)
                                            @if(!$targetUser->banned_at)
                                                <form method="POST" action="{{ route('moderator.users.ban', $targetUser->id) }}" onsubmit="return confirm('Yakin ingin mem-BANNED user {{ $targetUser->name }}? User tidak akan bisa login lagi.');">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-slate-800 text-white text-xs font-bold rounded-lg hover:bg-black transition shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                        Ban User
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('moderator.users.unban', $targetUser->id) }}" onsubmit="return confirm('Cabut status banned user {{ $targetUser->name }}?');">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-green-600 text-white text-xs font-bold rounded-lg hover:bg-green-700 transition shadow-sm">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        Unban User
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>

                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="text-center py-20">
                            <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-100">
                                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Semua Bersih!</h3>
                            <p class="text-slate-500">Tidak ada laporan yang menunggu tinjauan.</p>
                        </div>
                    @endforelse
                </div>

                @if($reports->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50">
                        {{ $reports->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>