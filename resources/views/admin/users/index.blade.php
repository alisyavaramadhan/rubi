<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            
            <div class="mb-6">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email user..." 
                           class="w-full md:w-96 rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-lg font-bold hover:bg-slate-700 transition">Cari</button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Bergabung</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50 transition {{ $user->banned_at ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <img class="h-10 w-10 rounded-full grayscale {{ $user->banned_at ? 'opacity-50' : '' }}" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" alt="">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold {{ $user->banned_at ? 'text-red-600 line-through' : 'text-slate-900' }}">
                                                {{ $user->name }}
                                            </div>
                                            <div class="text-xs text-slate-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->banned_at)
                                        <span class="px-2 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                                            BANNED
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                            Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.users.update-role', $user->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" 
                                                class="text-xs rounded border-slate-300 py-1 pl-2 pr-6 focus:ring-blue-500 focus:border-blue-500 cursor-pointer {{ $user->role === 'admin' ? 'font-bold text-red-600' : '' }}"
                                                {{ $user->banned_at ? 'disabled' : '' }}>
                                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                            <option value="moderator" {{ $user->role === 'moderator' ? 'selected' : '' }}>Moderator</option>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status ban user ini?')">
                                            @csrf @method('PATCH')
                                            @if($user->banned_at)
                                                <button type="submit" class="text-green-600 hover:text-green-900 font-bold text-xs bg-green-50 px-3 py-1.5 rounded border border-green-200 hover:bg-green-100 transition">
                                                    Buka Ban
                                                </button>
                                            @else
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold text-xs bg-red-50 px-3 py-1.5 rounded border border-red-200 hover:bg-red-100 transition">
                                                    Ban Akun
                                                </button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4 bg-slate-50 border-t border-slate-200">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>