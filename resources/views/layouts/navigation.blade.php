<nav x-data="{ open: false }" class="bg-slate-900 h-full flex items-center px-6">
    <!-- Primary Navigation Menu -->
    <div class="w-full flex justify-between items-center">
        <!-- Left Side: Navigation Links -->
        <div class="flex items-center space-x-1">
            <a href="{{ route('dashboard') }}" 
               class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Tableau de bord
            </a>
            <a href="{{ route('tasks.index') }}" 
               class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('tasks.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Mes Tâches
            </a>
            <a href="{{ route('services') }}" 
               class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('services') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Services
            </a>
            <a href="{{ route('contact') }}" 
               class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                Contact
            </a>
            <a href="{{ route('about') }}" 
               class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('about') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                À propos
            </a>
        </div>

        <!-- Right Side: User Menu -->
        <div class="flex items-center">
            <!-- Profile Dropdown -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center space-x-3 bg-slate-800 hover:bg-slate-700 p-1.5 pr-3 rounded-2xl transition-all duration-200 border border-slate-700 focus:outline-none">
                            <div class="w-8 h-8 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-bold text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-medium text-slate-300 hidden sm:block">{{ Auth::user()->name }}</span>
                            <i class="bx bx-chevron-down text-slate-500"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-slate-900 border border-slate-800 rounded-xl shadow-2xl overflow-hidden mt-2">
                            <div class="px-4 py-3 border-b border-slate-800 bg-slate-800/50">
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Compte</p>
                                <p class="text-xs text-white truncate font-medium">{{ Auth::user()->email }}</p>
                            </div>
                            
                            <a href="{{ route('profile.edit') }}" class="block w-full px-4 py-2 text-start text-sm leading-5 text-slate-300 hover:bg-slate-800 hover:text-white transition duration-150 ease-in-out">
                                <div class="flex items-center">
                                    <i class="bx bx-user mr-2 text-lg text-slate-500"></i>
                                    {{ __('Mon Profil') }}
                                </div>
                            </a>

                            <div class="border-t border-slate-800"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-400 hover:bg-red-500/10 hover:text-red-500 transition duration-150 ease-in-out">
                                    <div class="flex items-center">
                                        <i class="bx bx-log-out mr-2 text-lg"></i>
                                        {{ __('Déconnexion') }}
                                    </div>
                                </button>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
