<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center gap-2 mb-6 text-sm">
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-blue-600 font-medium">Home</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('categories.show', $thread->category->slug) }}" class="text-blue-600 font-bold hover:underline">
                    {{ $thread->category->name }}
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <div class="lg:col-span-9">
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                        <div class="p-6 md:p-8 flex gap-6">
                            
                            <div class="hidden md:flex flex-col items-center gap-2 pt-2">
                                @auth
                                    <x-vote-buttons :votable="$thread" :voteScore="$thread->vote_score" :userVote="$userVote?->value" />
                                @endauth
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                                    <div>
                                        <div class="flex items-center gap-3 mb-2">
                                            @if($thread->is_pinned)
                                                <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded border border-yellow-200 uppercase">Pinned</span>
                                            @endif
                                            @if($thread->is_locked)
                                                <span class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded border border-red-200 uppercase">Locked</span>
                                            @endif
                                            <span class="text-xs text-slate-400 font-medium">{{ $thread->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 leading-tight">
                                            {{ $thread->title }}
                                        </h1>
                                    </div>
                                    
                                    <div class="flex items-center gap-3">
                                        <div class="text-right hidden md:block">
                                            <a href="{{ route('profile.show', $thread->user) }}" class="text-sm font-bold text-slate-900 hover:text-blue-600 hover:underline transition">
                                                {{ $thread->user->name }}
                                            </a>
                                            <div class="text-xs text-slate-500">{{ $thread->user->role ?? 'Member' }}</div>
                                        </div>
                                        <a href="{{ route('profile.show', $thread->user) }}" class="hover:opacity-80 transition">
                                            <img src="{{ $thread->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($thread->user->name).'&background=random' }}" class="w-10 h-10 rounded-full border border-slate-200">
                                        </a>
                                    </div>
                                </div>

                                    @if($thread->type === 'poll')
                                    <div class="mb-8">
                                        @if(!$thread->poll && auth()->id() === $thread->user_id)
                                            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 rounded-2xl p-6 shadow-sm">
                                                <h3 class="font-bold text-indigo-900 mb-4 flex items-center gap-2">
                                                    <span class="bg-indigo-200 text-indigo-700 p-1 rounded"></span> Setup Polling
                                                </h3>
                                                <form action="{{ route('polls.store', $thread->slug) }}" method="POST">
                                                    @csrf
                                                    <div class="space-y-3">
                                                        <input type="text" name="question" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Tulis pertanyaan polling..." required>
                                                        <input type="text" name="options[]" class="w-full rounded-xl border-slate-200 text-sm" placeholder="Pilihan 1" required>
                                                        <input type="text" name="options[]" class="w-full rounded-xl border-slate-200 text-sm" placeholder="Pilihan 2" required>
                                                    </div>
                                                    <button type="submit" class="mt-4 bg-indigo-600 text-white px-5 py-2 rounded-xl text-sm font-bold shadow hover:bg-indigo-700 transition">Buat Polling</button>
                                                </form>
                                            </div>
                                        @elseif($thread->poll)
                                            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm mb-6">
                                                <h3 class="font-extrabold text-xl text-slate-800 mb-6">{{ $thread->poll->question }}</h3>
                                                
                                                <div class="space-y-4">
                                                    @foreach($thread->poll->options as $option)
                                                        @php
                                                            $totalVotes = $thread->poll->votes->count();
                                                            $optionVotes = $option->votes->count();
                                                            $percentage = $totalVotes > 0 ? round(($optionVotes / $totalVotes) * 100) : 0;
                                                            $isVoted = $userPollVote && $userPollVote->poll_option_id == $option->id;
                                                        @endphp
                                                        
                                                        <div class="relative group">
                                                            <div class="relative w-full bg-slate-50 rounded-xl overflow-hidden border {{ $isVoted ? 'border-blue-500 ring-1 ring-blue-500' : 'border-slate-200 hover:border-slate-300' }} transition-all h-12 flex items-center">
                                                                
                                                                <div class="absolute top-0 left-0 h-full {{ $isVoted ? 'bg-blue-100' : 'bg-slate-200' }} transition-all duration-1000 ease-out" style="width: {{ $percentage }}%"></div>
                                                                
                                                                <div class="relative z-10 flex justify-between items-center w-full px-4">
                                                                    <span class="font-bold text-sm {{ $isVoted ? 'text-blue-800' : 'text-slate-700' }}">
                                                                        {{ $option->option }} 
                                                                        @if($isVoted) <span class="ml-2 text-xs bg-blue-600 text-white px-2 py-0.5 rounded-full">Pilihanmu</span> @endif
                                                                    </span>
                                                                    <span class="text-xs font-bold {{ $isVoted ? 'text-blue-700' : 'text-slate-500' }}">{{ $percentage }}%</span>
                                                                </div>

                                                                @auth
                                                                    @if(!$userPollVote)
                                                                        <form action="{{ route('polls.vote', $thread->poll->id) }}" method="POST" class="absolute inset-0 z-20 cursor-pointer">
                                                                            @csrf
                                                                            <input type="hidden" name="poll_option_id" value="{{ $option->id }}">
                                                                            <button type="submit" class="w-full h-full opacity-0" title="Klik untuk vote"></button>
                                                                        </form>
                                                                    @endif
                                                                @endauth
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="mt-4 text-xs text-slate-400 font-medium text-right">
                                                    Total Suara: {{ $totalVotes }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                                @if($thread->type === 'event')
                                <div class="mb-8">
                                    @if(!$thread->event && auth()->id() === $thread->user_id)
                                        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-100 rounded-2xl p-6 shadow-sm">
                                            <h3 class="font-bold text-emerald-900 mb-4">Setup Detail Event</h3>
                                            <form action="{{ route('events.store', $thread->slug) }}" method="POST">
                                                @csrf
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-xs font-bold text-emerald-800 ml-1">Tanggal & Waktu</label>
                                                        <input type="date" name="event_date" class="w-full rounded-xl border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 mt-1" required>
                                                    </div>
                                                    <div>
                                                        <label class="text-xs font-bold text-emerald-800 ml-1">Lokasi</label>
                                                        <input type="text" name="location" class="w-full rounded-xl border-emerald-200 focus:border-emerald-500 focus:ring-emerald-500 mt-1" required placeholder="Contoh: Zoom / Gedung A">
                                                    </div>
                                                </div>
                                                <button type="submit" class="mt-4 bg-emerald-600 text-white px-5 py-2 rounded-xl text-sm font-bold shadow hover:bg-emerald-700 transition">Simpan Event</button>
                                            </form>
                                        </div>
                                    @elseif($thread->event)
                                        <div class="flex flex-col md:flex-row bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
                                            <div class="bg-blue-600 text-white p-6 flex flex-col items-center justify-center min-w-[120px]">
                                                <span class="text-4xl font-black">{{ \Carbon\Carbon::parse($thread->event->event_date)->format('d') }}</span>
                                                <span class="text-sm font-bold uppercase tracking-wider">{{ \Carbon\Carbon::parse($thread->event->event_date)->format('M Y') }}</span>
                                            </div>
                                            
                                            <div class="p-6 flex-1 flex flex-col md:flex-row justify-between items-center gap-6">
                                                <div>
                                                    <h3 class="font-bold text-lg text-slate-800 mb-1">Detail Acara</h3>
                                                    <div class="flex items-center gap-2 text-slate-600 text-sm mb-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                        {{ $thread->event->location }}
                                                    </div>
                                                    <div class="flex items-center gap-2 text-slate-500 text-xs">
                                                        <span>Going: <b>{{ $thread->event->rsvps->where('status', 'going')->count() }}</b></span>
                                                        <span>&bull;</span>
                                                        <span>Maybe: <b>{{ $thread->event->rsvps->where('status', 'maybe')->count() }}</b></span>
                                                    </div>
                                                </div>

                                                @auth
                                                    <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                                                        <form action="{{ route('events.rsvp', $thread->event->id) }}" method="POST">
                                                            @csrf
                                                            <label class="block text-xs font-bold text-slate-500 mb-1 text-center">Kehadiran Anda</label>
                                                            <select name="status" onchange="this.form.submit()" class="text-sm rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 cursor-pointer min-w-[140px]">
                                                                <option value="not_going" {{ $userRsvp?->status == 'not_going' ? 'selected' : '' }}>Tidak Hadir</option>
                                                                <option value="maybe" {{ $userRsvp?->status == 'maybe' ? 'selected' : '' }}>Mungkin</option>
                                                                <option value="going" {{ $userRsvp?->status == 'going' ? 'selected' : '' }}>Hadir</option>
                                                            </select>
                                                        </form>
                                                    </div>
                                                @endauth
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                                <div class="prose prose-slate max-w-none prose-img:rounded-xl prose-a:text-blue-600 hover:prose-a:underline">
                                    {!! nl2br(e($thread->body)) !!}
                                    @if($thread->image_path)
                                        <div class="mb-6 mt-4">
                                            <img src="{{ asset('storage/' . $thread->image_path) }}" class="w-full max-h-[500px] object-contain rounded-xl border border-slate-200 bg-slate-50" alt="Thread Image">
                                        </div>
                                    @endif

                                <div class="prose prose-slate max-w-none prose-img:rounded-xl prose-a:text-blue-600 hover:prose-a:underline">
                                    {!! nl2br(e($thread->body)) !!}
                                </div>
                                </div>

                                @if($thread->tags->count() > 0)
                                    <div class="mt-8 flex flex-wrap gap-2">
                                        @foreach($thread->tags as $tag)
                                            <a href="{{ route('tags.show', $tag->slug) }}" class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-bold rounded-full hover:bg-slate-200 transition">
                                                #{{ $tag->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex gap-4">
                                        @auth
                                            @can('update', $thread)
                                                <a href="{{ route('threads.edit', $thread->slug) }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 transition flex items-center gap-1">Edit</a>
                                                <form method="POST" action="{{ route('threads.destroy', $thread->slug) }}" onsubmit="return confirm('Yakin ingin menghapus thread ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-xs font-bold text-slate-500 hover:text-red-600 transition flex items-center gap-1">Delete</button>
                                                </form>
                                            @endcan
                                        @endauth
                                    </div>
                                    
                                    <button onclick="document.getElementById('reportModal').classList.remove('hidden')" class="text-xs font-bold text-slate-400 hover:text-red-500 transition flex items-center gap-1">
                                        Report
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-6 flex items-center gap-2">
                        <span class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">{{ $posts->count() }}</span>
                        <h3 class="text-lg font-bold text-slate-800">Komentar</h3>
                    </div>

                    <div class="space-y-6">
                        @forelse($posts as $post)
                            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex gap-4 {{ $post->user_id == $thread->user_id ? 'ring-2 ring-blue-500/10 bg-blue-50/30' : '' }}">
                                <div class="hidden md:block flex-shrink-0 text-center">
                                    <a href="{{ route('profile.show', $post->user) }}" class="hover:opacity-80 transition">
                                        <img src="{{ $post->user->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&background=random' }}" class="w-10 h-10 rounded-full border border-slate-200 mx-auto mb-2">
                                    </a>
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('profile.show', $post->user) }}" class="font-bold text-slate-900 hover:text-blue-600 hover:underline transition">
                                                {{ $post->user->name }}
                                            </a>
                                            @if($post->user_id == $thread->user_id)
                                                <span class="text-[10px] bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded font-bold uppercase">OP</span>
                                            @endif
                                            <span class="text-xs text-slate-400">&bull; {{ $post->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>

                                    <div class="prose prose-sm prose-slate max-w-none mb-4 text-slate-700">
                                        {!! nl2br(e($post->body)) !!}
                                    </div>
                                    
                                    @if($post->image_path)
                                        <div class="mb-4">
                                            <img src="{{ asset('storage/' . $post->image_path) }}" class="max-h-64 rounded-lg border border-slate-200">
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-4">
                                        @auth
                                            <x-vote-buttons :votable="$post" />
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 bg-slate-50 rounded-xl border-2 border-dashed border-slate-200">
                                <p class="text-slate-500 font-medium">Belum ada komentar.</p>
                            </div>
                        @endforelse
                    </div>

                    @auth
                        @if(!$thread->is_locked)
                            <div class="mt-10 bg-white rounded-2xl shadow-lg border border-slate-200 p-6">
                                <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">Tulis Balasan</h3>
                                <form method="POST" action="{{ route('posts.store', $thread->slug) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <textarea name="body" rows="6" required placeholder="Apa pendapatmu?" class="w-full rounded-xl border-slate-200"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Upload Gambar (Opsional)</label>
                                        <input type="file" name="image" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                                    </div>
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-xl shadow-lg">Kirim Balasan</button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    @endauth

                </div>

                <div class="lg:col-span-3 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-3">Tentang Kategori</span>
                        <h4 class="font-bold text-slate-800 mb-2">{{ $thread->category->name }}</h4>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="reportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Laporkan Thread Ini</h3>
                <form action="{{ route('reports.store') }}" method="POST" class="mt-2 text-left">
                    @csrf
                    <input type="hidden" name="reportable_type" value="App\Models\Thread">
                    <input type="hidden" name="reportable_id" value="{{ $thread->id }}">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1">Alasan</label>
                        <select name="reason" class="w-full border rounded p-2">
                            <option value="Spam">Spam</option>
                            <option value="Sara">SARA</option>
                            <option value="Kasarr">Kata Kasar</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1">Deskripsi (Opsional)</label>
                        <textarea name="description" class="w-full border rounded p-2"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('reportModal').classList.add('hidden')" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>