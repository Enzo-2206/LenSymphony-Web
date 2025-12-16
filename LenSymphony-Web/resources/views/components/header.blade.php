<div class="fixed top-4 left-0 right-0 z-50 flex justify-center px-4">
    <nav class="pointer-events-auto w-full max-w-5xl bg-[#121212]/80 backdrop-blur-xl border border-white/10 rounded-full shadow-2xl shadow-black/50 px-6 py-3 flex justify-between items-center transition-all duration-300 hover:border-white/20 hover:bg-[#121212]/90">

        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="relative w-9 h-9 rounded-full overflow-hidden border border-white/10 group-hover:border-purple-500 transition-colors">
                <img
                    src="{{ asset('images/LenSymphony.png') }}"
                    alt="LenSymphony"
                    class="w-full h-full object-cover"
                />
            </div>
            <span class="hidden sm:block text-lg font-bold tracking-tight text-white group-hover:text-purple-400 transition-colors">
                LenSymphony
            </span>
        </a>

        <div class="hidden md:flex items-center bg-white/5 rounded-full px-1 p-1 border border-white/5">
            <a href="{{ route('home') }}" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all {{ request()->routeIs('home') ? 'bg-white/10 text-white' : '' }}">
                Accueil
            </a>
            <a href="{{ route('partitions.index') }}" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all {{ request()->routeIs('partitions.*') ? 'bg-white/10 text-white' : '' }}">
                Partitions
            </a>
            <a href="{{ route('contact') }}" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all {{ request()->routeIs('contact') ? 'bg-white/10 text-white' : '' }}">
                Contact
            </a>
        </div>

        <div class="flex items-center gap-3">

            @guest
                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition-colors">
                    Se connecter
                </a>

                <a href="{{ route('register') }}" class="bg-purple-500 text-black px-5 py-2 rounded-full text-sm font-bold shadow-lg shadow-purple-500/20 hover:bg-purple-400 hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <span>S'inscrire</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            @endguest

            @auth
                <div class="flex items-center gap-3">

                    <a href="{{ route('profil.show') }}" class="group flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-sm font-bold text-gray-300 hover:text-white hover:bg-white/10 hover:border-purple-500/50 transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 group-hover:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>{{ Auth::user()->username }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500/10 border border-red-500/50 text-red-400 px-3 py-2 rounded-full hover:bg-red-500 hover:text-white hover:scale-105 transition-all duration-300 flex items-center justify-center" title="Se déconnecter">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endauth

        </div>

    </nav>
</div>
