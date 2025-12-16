<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between h-16"> 
            
            <div class="flex">
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        
                        <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center text-white shadow-md group-hover:scale-105 transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                            </svg>
                        </div>
                        <span class="font-bold text-xl tracking-tight text-slate-900 hidden md:block">Rubi</span>
                    </a>
                </div>

                
                <div class="hidden space-x-2 sm:-my-px sm:ml-8 sm:flex items-center">
                    
                    <a href="{{ route('home') }}" 
                       class="px-4 py-2 rounded-lg font-bold text-sm transition-all duration-200 flex items-center gap-2
                       {{ request()->routeIs('home') 
                          ? 'bg-blue-50 text-blue-700' 
                          : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50' }}">
                        {{ __('Beranda') }}
                    </a>
                    
                    <a href="{{ route('categories.index') }}" 
                       class="px-4 py-2 rounded-lg font-bold text-sm transition-all duration-200 flex items-center gap-2
                       {{ request()->routeIs('categories.*') 
                          ? 'bg-blue-50 text-blue-700' 
                          : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50' }}">
                        {{ __('Kategori') }}
                    </a>

                    @auth
                        <a href="{{ route('threads.index') }}" 
                           class="px-4 py-2 rounded-lg font-bold text-sm transition-all duration-200 flex items-center gap-2
                           {{ request()->routeIs('threads.index') 
                              ? 'bg-blue-50 text-blue-700' 
                              : 'text-slate-600 hover:text-blue-600 hover:bg-slate-50' }}">
                            {{ __('Thread Baru') }}
                        </a>
                    @endauth
                </div>
            </div>

            
            <div class="hidden sm:flex sm:items-center sm:ml-6 gap-4">
                
                
                <form action="{{ route('search.index') }}" method="GET" class="relative">
                    <input type="text" name="q" placeholder="Cari topik..." class="bg-slate-100 text-slate-800 text-xs rounded-full border-none focus:ring-2 focus:ring-blue-500 py-2 pl-4 pr-9 w-56 placeholder-slate-400 transition focus:bg-white shadow-inner">
                    <button type="submit" class="absolute right-3 top-2 text-slate-400 hover:text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>

                @auth
                    
                    <div class="flex items-center gap-1 border-r border-slate-200 pr-4 mr-1">
                        <a href="{{ route('notifications.index') }}" class="text-slate-400 hover:text-blue-600 relative transition p-1.5 rounded-full hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            <span class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full ring-1 ring-white bg-red-500"></span>
                        </a>
                        <a href="{{ route('messages.index') }}" class="text-slate-400 hover:text-blue-600 transition p-1.5 rounded-full hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </a>
                    </div>

                    
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-1 py-1 border border-transparent text-sm leading-4 font-medium rounded-full text-slate-600 hover:text-slate-800 focus:outline-none transition ease-in-out duration-150 group">
                                <div class="w-8 h-8 rounded-full border border-slate-100 shadow-sm overflow-hidden group-hover:border-blue-200 transition">
                                    <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full object-cover">
                                </div>
                                <div class="hidden md:flex flex-col items-start">
                                    <span class="font-bold text-xs text-slate-800 leading-tight">{{ Auth::user()->name }}</span>
                                </div>
                                <svg class="fill-current h-3 w-3 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            
                            <div class="px-4 py-2 border-b border-slate-100 text-[10px] text-slate-400 uppercase font-bold tracking-wider">
                                Manage Account
                            </div>
                            
                            @if(Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('admin.dashboard')" class="text-blue-600 font-bold bg-blue-50 hover:bg-blue-100 text-xs">
                                    {{ __('Admin Panel') }}
                                </x-dropdown-link>
                                <div class="border-t border-slate-100"></div>
                            @endif

                            @if(Auth::user()->role === 'moderator')
                                <x-dropdown-link :href="route('moderator.dashboard')" class="text-purple-600 font-bold bg-purple-50 hover:bg-purple-100 text-xs">
                                    {{ __('Moderator Panel') }}
                                </x-dropdown-link>
                                <div class="border-t border-slate-100"></div>
                            @endif

                            <x-dropdown-link :href="route('dashboard')" class="text-xs">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <div class="border-t border-slate-100"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="text-red-600 hover:bg-red-50 text-xs block w-full px-4 py-2 text-start">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-blue-600 px-3 py-2 transition">
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                            Register
                        </a>
                    </div>
                @endauth
            </div>

            
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100 absolute w-full z-50 shadow-xl">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('Beranda') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                {{ __('Kategori') }}
            </x-responsive-nav-link>
            @auth
            <x-responsive-nav-link :href="route('threads.index')" :active="request()->routeIs('threads.index')">
                {{ __('Thread Baru') }}
            </x-responsive-nav-link>
            @endauth
        </div>
        
        @auth
        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="px-4 flex items-center gap-3">
                <img src="{{ Auth::user()->avatar_url }}" class="w-10 h-10 rounded-full border border-slate-200 object-cover">
                <div>
                    <div class="font-bold text-base text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="mt-3 space-y-1">
                @if(Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" class="text-blue-600 font-bold bg-blue-50">
                        {{ __('Admin Panel') }}
                    </x-responsive-nav-link>
                @endif

                @if(Auth::user()->role === 'moderator')
                    <x-responsive-nav-link :href="route('moderator.dashboard')" class="text-purple-600 font-bold bg-purple-50">
                        {{ __('Moderator Panel') }}
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('dashboard')">{{ __('Profile') }}</x-responsive-nav-link>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-600 font-bold">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <div class="p-4 border-t border-slate-200 space-y-2">
            <a href="{{ route('login') }}" class="block text-center w-full py-3 bg-slate-100 text-slate-700 font-bold rounded-xl">Log In</a>
            <a href="{{ route('register') }}" class="block text-center w-full py-3 bg-blue-600 text-white font-bold rounded-xl">Register</a>
        </div>
        @endauth
    </div>
</nav>