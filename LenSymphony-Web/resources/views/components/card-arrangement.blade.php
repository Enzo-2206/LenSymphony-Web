@props(['arrangement'])

<div class="bg-[#181818] border border-white/10 rounded-lg overflow-hidden hover:bg-[#282828] transition duration-300 group flex flex-col h-full relative shadow-lg">

    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-white font-bold truncate text-lg group-hover:text-purple-400 transition-colors">
                    {{ $arrangement->title ?? 'Sans titre' }}
                </h3>
                <span class="text-purple-600/50 bg-purple-600/10 p-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                </span>
            </div>

            <p class="text-gray-400 text-sm mb-4">
                Arrangé par <span class="text-white font-medium">{{ $arrangement->user->username ?? 'Inconnu' }}</span>
            </p>
        </div>

        <div class="flex justify-between items-center text-xs text-gray-500 border-t border-white/5 pt-3 mt-2">
            <span>{{ $arrangement->created_at->format('d/m/Y') }}</span>
            <span>Note: 0/5</span>
        </div>
    </div>

    <div class="px-4 pb-4 pt-0 flex gap-2 mt-auto">

        @can('play', $arrangement)
            <button class="flex-1 bg-purple-600 hover:bg-purple-500 text-white py-2 rounded-lg font-bold text-sm flex items-center justify-center gap-2 transition shadow-lg shadow-purple-900/20">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" /></svg>
                Écouter
            </button>
        @else
            <a href="{{ route('login') }}" class="flex-1 bg-white/5 border border-white/10 text-gray-400 hover:text-white py-2 rounded-lg text-xs flex items-center justify-center transition">
                Connectez-vous pour écouter
            </a>
        @endcan

        @if(auth()->check())
            @can('delete', $arrangement)
                <form action="#" method="POST" onsubmit="return confirm('Supprimer cet arrangement ?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white p-2 rounded-lg transition-colors h-full flex items-center" title="Supprimer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            @endcan
        @endif
    </div>
</div>
