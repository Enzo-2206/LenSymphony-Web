@props(['arrangement'])

<div class="bg-[#181818] border border-white/10 rounded-lg overflow-hidden hover:bg-[#282828] transition duration-300 group flex flex-col h-full relative shadow-lg">

    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-white font-bold truncate text-lg group-hover:text-purple-400 transition-colors">
                    <a href="{{ route('arrangements.show', $arrangement) }}" class="focus:outline-none">
                        {{ $arrangement->title ?? 'Sans titre' }}
                    </a>
                </h3>
                <span class="text-purple-600/50 bg-purple-600/10 p-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                </span>
            </div>

            <p class="text-gray-400 text-sm mb-4">
                Arrangé par <span class="text-white font-medium">{{ $arrangement->user->username ?? 'Inconnu' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-4 text-xs text-gray-500 border-t border-white/5 pt-3 mt-2">
            <div class="flex items-center gap-1 text-gray-400 group-hover:text-green-400 transition" title="Likes">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                <span>{{ $arrangement->likes_count ?? 0 }}</span>
            </div>

            <div class="flex items-center gap-1 text-gray-400 group-hover:text-red-400 transition" title="Dislikes">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714.211-1.412.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/></svg>
                <span>{{ $arrangement->dislikes_count ?? 0 }}</span>
            </div>

            <div class="flex items-center gap-1 ml-auto text-gray-400 group-hover:text-blue-400 transition" title="Commentaires">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                <span>{{ $arrangement->comments_count ?? 0 }}</span>
            </div>
        </div>
    </div>

    <div class="px-4 pb-4 pt-0 flex gap-2 mt-auto">

        @can('play', $arrangement)
            <a href="{{ route('arrangements.show', $arrangement) }}" class="flex-1 bg-purple-600 hover:bg-purple-500 text-white py-2 rounded-lg font-bold text-sm flex items-center justify-center gap-2 transition shadow-lg shadow-purple-900/20">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" /></svg>
                Écouter
            </a>
        @else
            <a href="{{ route('login') }}" class="flex-1 bg-white/5 border border-white/10 text-gray-400 hover:text-white py-2 rounded-lg text-xs flex items-center justify-center transition">
                Connectez-vous pour écouter
            </a>
        @endcan

        @if(auth()->check())
            @can('delete', $arrangement)
                <form action="{{ route('arrangements.destroy', $arrangement) }}" method="POST" onsubmit="return confirm('Supprimer cet arrangement ?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white p-2 rounded-lg transition-colors h-full flex items-center" title="Supprimer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            @endcan
        @endif
    </div>
</div>
