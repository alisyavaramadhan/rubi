<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Saran Kategori</h1>
                    <p class="text-slate-500 text-sm">Daftar masukan pengguna untuk kategori baru.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 font-bold text-slate-800 uppercase text-xs tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-4">User</th>
                                <th class="px-6 py-4">Saran Kategori</th>
                                <th class="px-6 py-4">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($requests as $request)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="font-bold text-slate-800">{{ $request->user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-slate-700 leading-relaxed max-w-2xl">{{ $request->content }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-slate-500 text-xs">
                                        {{ $request->created_at->translatedFormat('d F Y, H:i') }}
                                        <span class="block text-[10px] text-slate-400">{{ $request->created_at->diffForHumans() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-slate-400">
                                        Belum ada saran masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($requests->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
