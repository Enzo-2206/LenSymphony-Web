<nav class="pointer-events-auto w-full max-w-5xl bg-[#121212]/80 backdrop-blur-xl border border-white/10 rounded-full shadow-2xl shadow-black/50 px-6 py-3 flex justify-between items-center transition-all duration-300 hover:border-white/20 hover:bg-[#121212]/90">

    <a href="/" class="flex items-center gap-3 group">
        <div class="relative w-9 h-9 rounded-full overflow-hidden border border-white/10 group-hover:border-purple-500 transition-colors">
            <img
                src="{{ Vite::asset('resources/images/LenSymphony.png') }}"
                alt="LenSymphony"
                class="w-full h-full object-cover"
            >
        </div>
        <span class="hidden sm:block text-lg font-bold tracking-tight text-white group-hover:text-purple-400 transition-colors">
            LenSymphony
        </span>
    </a>

    <div class="hidden md:flex items-center bg-white/5 rounded-full px-1 p-1 border border-white/5">
        <a href="/" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all">
            Accueil
        </a>
        <a href="/about" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all">
            À propos
        </a>
        <a href="/contact" class="px-5 py-1.5 rounded-full text-sm font-medium text-gray-300 hover:text-white hover:bg-white/10 transition-all">
            Contact
        </a>
    </div>

    <div class="flex items-center gap-4">
        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-400 hover:text-white transition-colors">
            Se connecter
        </a>

        <a href="{{ route('register') }}" class="bg-purple-500 text-black px-5 py-2 rounded-full text-sm font-bold shadow-lg shadow-green-500/20 hover:bg-purple-400 hover:scale-105 transition-all duration-300 flex items-center gap-2">
            <span>S'inscrire</span>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>

</nav>
