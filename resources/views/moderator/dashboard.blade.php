<x-app-layout>
    <div class="min-h-screen bg-slate-50">
        
        {{-- Header Biru Gelap --}}
        <div class="bg-slate-900 text-white pb-32 pt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <h1 class="text-3xl font-extrabold tracking-tight">Moderator Dashboard</h1>
                    <a href="{{ route('home') }}" class="text-sm font-bold text-slate-300 hover:text-white transition flex items-center gap-2">
                        &larr; Kembali ke Forum
                    </a>
                </div>
                                
                                {{-- Stats Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {{-- Card 1: Banned --}}
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Banned Users</span>
                        <span class="text-3xl font-extrabold">{{ $bannedUsers }}</span>
                    </div>
                    
                    {{-- Card 2: Pending --}}
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Pending Reports</span>
                        <span class="text-3xl font-extrabold text-yellow-400">{{ $pendingReports }}</span>
                    </div>

                    {{-- Card 3: Completed (BARU) --}}
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-xl p-6 text-white">
                        <span class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1">Completed Reports</span>
                        <span class="text-3xl font-extrabold text-green-400">{{ $completedReports }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content (Overlap ke atas) --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Sidebar Menu --}}
                <div class="col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
                        <div class="p-5 border-b border-slate-100 bg-slate-50">
                            <h3 class="font-bold text-slate-800">Menu Manajemen</h3>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition group">
                                <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex-shrink-0 flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <div>
                                    <span class="block font-bold text-slate-800">Laporan</span>
                                    <span class="text-xs text-slate-500">Moderasi konten bermasalah</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Area Utama --}}
                <div class="col-span-1 lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8 text-center min-h-[200px] flex flex-col justify-center items-center">
                        <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">Area Moderator</h3>
                        <p class="text-slate-500 mt-2 max-w-md mx-auto">Selamat datang di panel moderasi. Gunakan menu di samping untuk mengelola laporan.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>