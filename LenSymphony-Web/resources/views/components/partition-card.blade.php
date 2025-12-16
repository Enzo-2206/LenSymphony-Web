@props(['partition'])

<div class="bg-[#181818] border border-white/10 rounded-xl overflow-hidden hover:border-purple-500/50 transition duration-300 group flex flex-col h-full relative shadow-lg">

    {{-- LIEN PRINCIPAL (IMAGE + TEXTE) --}}
    <a href="{{ route('partitions.show', $partition) }}" class="block flex-grow">

        {{-- Image / Header --}}
        {{-- CHANGEMENT ICI : Remplacement de from-gray-800 par from-purple-900 --}}
        <div class="h-32 bg-gradient-to-br from-purple-900 to-black relative overflow-hidden">
            <div class="absolute inset-0 flex items-center justify-center text-white/10 text-8xl font-serif font-bold select-none group-hover:scale-110 transition duration-700">
                ♪
            </div>
            <div class="absolute bottom-3 left-4">
                {{-- J'ai aussi légèrement ajusté le badge de genre pour qu'il ressorte mieux sur le fond violet --}}
                <span class="bg-black/40 backdrop-blur border border-purple-500/30 text-xs px-2 py-1 rounded text-purple-200 uppercase tracking-wider">
                    {{ $partition->genre }}
                </span>
            </div>
        </div>

        {{-- Corps de la carte --}}
        <div class="p-5 flex flex-col gap-2">

            {{-- Titre et Compositeur --}}
            <div>
                <h3 class="text-white font-bold truncate text-lg group-hover:text-purple-400 transition-colors" title="{{ $partition->title }}">
                    {{ $partition->title }}
                </h3>
                <p class="text-gray-400 text-sm truncate">
                    {{ $partition->composer }}
                </p>
            </div>

            {{-- Métadonnées (Date, Auteur, Compteur) --}}
            <div class="mt-4 pt-3 border-t border-white/5 flex justify-between items-end text-xs text-gray-500">

                <div class="flex flex-col gap-1">
                    <span>Ajouté le {{ $partition->created_at->format('d/m/Y') }}</span>
                    <span class="text-purple-400 font-medium">
                        Par {{ $partition->user->username ?? 'Inconnu' }}
                    </span>
                </div>

                {{-- Compteur d'arrangements --}}
                <div class="flex items-center gap-1 bg-white/5 px-2 py-1 rounded" title="Nombre d'arrangements">
                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                    <span class="font-bold text-gray-200">
                        {{ $partition->arrangements_count ?? 0 }}
                    </span>
                </div>
            </div>
        </div>
    </a>

    {{-- BARRE D'ACTIONS (FOOTER) --}}
    <div class="p-3 bg-white/5 flex justify-between items-center gap-2 border-t border-white/5">

        {{-- Bouton VOIR --}}
        <a href="{{ route('partitions.show', $partition) }}" class="flex-1 text-center text-xs font-bold uppercase tracking-wide text-gray-400 hover:text-white hover:bg-white/10 py-2 rounded transition">
            Voir détails
        </a>

        {{-- Actions PROPRIÉTAIRE ou ADMIN --}}
        @auth
            @if(Auth::user()->user_id === $partition->user_id || Auth::user()->role === 'admin')

                <div class="flex items-center gap-1 border-l border-white/10 pl-2">
                    {{-- Modifier --}}
                    <a href="{{ route('partitions.edit', $partition) }}" class="p-1.5 hover:bg-white/10 rounded text-yellow-500 transition" title="Modifier">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </a>

                    {{-- Supprimer (Si pas d'arrangements) --}}
                    @if(($partition->arrangements_count ?? 0) === 0)
                        <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 hover:bg-red-500/20 rounded text-red-500 transition" title="Supprimer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    @else
                        {{-- Cadenas (Suppression impossible) --}}
                        <span class="p-1.5 text-gray-600 cursor-not-allowed" title="Suppression impossible (Arrangements existants)">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                    @endif
                </div>
            @endif
        @endauth

    </div>
</div>
