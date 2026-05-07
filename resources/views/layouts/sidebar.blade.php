<aside class="flex flex-col h-full bg-slate-900 text-slate-300 shadow-2xl transition-all duration-300 ease-in-out border-r border-slate-800 overflow-y-auto overflow-x-hidden">
    <!-- Profil + Toggle (Centrage Corrigé) -->
    <div class="relative py-6 border-b border-slate-800 bg-slate-800/30 flex flex-col transition-all duration-300" :class="sidebarOpen ? 'px-6 items-start' : 'px-0 items-center'">
        
        <!-- Toggle Button -->
        <div :class="sidebarOpen ? 'absolute top-2 right-2' : 'mb-6'" class="z-10">
            <button @click="sidebarOpen = !sidebarOpen" 
                    class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-400 hover:bg-slate-800 transition-all duration-200 focus:outline-none">
                <i class="bx bx-menu-alt-left text-2xl" :class="sidebarOpen ? '' : 'rotate-180'"></i>
            </button>
        </div>

        <div class="flex items-center justify-center" :class="sidebarOpen ? 'space-x-3' : 'flex-col space-y-0'">
            <!-- Avatar -->
            <div class="w-12 h-12 flex-shrink-0 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-indigo-500/20 border-2 border-indigo-500/50">
                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
            </div>
            
            <!-- User Info (Hidden when closed) -->
            <div class="flex-1 overflow-hidden" x-show="sidebarOpen" x-transition>
                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                <div class="flex items-center text-[10px] text-green-400 font-medium">
                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                    Connecté
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 space-y-2 mt-6 overflow-y-auto scrollbar-hide">
        <p x-show="sidebarOpen" class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Navigation</p>
        
        <a href="{{ route('dashboard') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-dashboard text-xl {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Tableau de bord</span>
        </a>

        <a href="{{ route('tasks.index') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('tasks.*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-layer text-xl {{ request()->routeIs('tasks.*') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Mes Tâches</span>
        </a>

        <p x-show="sidebarOpen" class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mt-8 mb-2">Découvrir</p>

        <a href="{{ route('services') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('services') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-briefcase text-xl {{ request()->routeIs('services') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Services</span>
        </a>

        <a href="{{ route('contact') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-envelope text-xl {{ request()->routeIs('contact') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Contact</span>
        </a>

        <a href="{{ route('about') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('about') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-info-circle text-xl {{ request()->routeIs('about') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">À propos</span>
        </a>

        <p x-show="sidebarOpen" class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mt-8 mb-2">Admin</p>

        <a href="{{ route('users.index') }}" 
           class="group flex items-center py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('users.index') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'hover:bg-slate-800 hover:text-white' }}"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-group text-xl {{ request()->routeIs('users.index') ? 'text-white' : 'text-slate-500 group-hover:text-indigo-400' }}" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Utilisateurs</span>
        </a>
    </nav>

    <!-- Bottom Actions -->
    <div class="p-4 border-t border-slate-800 bg-slate-900/50">
        <a href="{{ route('profile.edit') }}" 
           class="group flex items-center py-2 text-sm font-medium rounded-xl transition-all duration-200 hover:bg-slate-800 hover:text-white mb-2"
           :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
            <i class="bx bxs-user-detail text-lg text-slate-500 group-hover:text-indigo-400" :class="sidebarOpen ? 'mr-3' : ''"></i>
            <span x-show="sidebarOpen">Mon Profil</span>
        </a>
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                    class="w-full flex items-center py-2 text-sm font-medium rounded-xl transition-all duration-200 text-slate-400 hover:bg-red-500/10 hover:text-red-500"
                    :class="sidebarOpen ? 'px-4' : 'justify-center px-0'">
                <i class="bx bx-log-out text-lg" :class="sidebarOpen ? 'mr-3' : ''"></i>
                <span x-show="sidebarOpen">Déconnexion</span>
            </button>
        </form>
    </div>

    <!-- External Assets -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        aside {
            scrollbar-width: thin;
            scrollbar-color: rgba(71, 85, 105, 0.2) transparent;
        }
        aside::-webkit-scrollbar {
            width: 4px;
        }
        aside::-webkit-scrollbar-thumb {
            background-color: rgba(71, 85, 105, 0.2);
            border-radius: 20px;
        }
    </style>
</aside>
