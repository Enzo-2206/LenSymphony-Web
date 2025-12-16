<x-layout.app>
    <div class="container mx-auto px-6 py-12">

        {{-- GESTION DES MESSAGES FLASH (Important pour le feedback modification fichier) --}}
        @if(session('alert.warning'))
            <div class="mb-6 bg-yellow-900/50 border border-yellow-500 text-yellow-200 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {{ session('alert.warning') }}
            </div>
        @endif
        @if(session('alert.success'))
            <div class="mb-6 bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('alert.success') }}
            </div>
        @endif
            <div class="bg-[#181818] rounded-2xl p-8 border border-white/10 shadow-2xl flex flex-col md:flex-row gap-8 mb-12">

                    @if($partition->musicxml_file)
                        <a href="{{ Storage::url($partition->musicxml_file) }}" target="_blank"
                           class="bg-white hover:bg-gray-200 text-black px-6 py-3 rounded-xl font-bold transition transform hover:scale-[1.02] flex items-center justify-center gap-2 shadow-lg text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                            Télécharger MusicXML
                        </a>
                    @endif

                    @if($partition->pdf_file)
                        <a href="{{ Storage::url($partition->pdf_file) }}" target="_blank"
                           class="bg-red-600 hover:bg-red-500 text-white px-6 py-3 rounded-xl font-bold transition transform hover:scale-[1.02] flex items-center justify-center gap-2 shadow-lg text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            Télécharger PDF
                        </a>
                    @endif
                </div>
        <div class="bg-[#181818] rounded-2xl p-8 border border-white/10 shadow-2xl flex flex-col md:flex-row gap-8 mb-12">

            <div class="flex-grow flex flex-col justify-center">
                <div class="mb-6">
                    <span class="bg-purple-600/20 text-purple-400 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4 inline-block">
                        {{ $partition->genre }}
                    </span>
                    <h1 class="text-4xl md:text-5xl font-black text-white mb-2 tracking-tight">{{ $partition->title }}</h1>
                    <p class="text-xl text-gray-400">de <span class="text-white font-semibold">{{ $partition->composer }}</span></p>
                </div>

                <div class="grid grid-cols-2 gap-6 border-t border-white/10 pt-6 mb-8 text-sm">
                    <div>
                        <p class="text-gray-500 mb-1">Ajouté par</p>
                        <p class="text-white font-medium">{{ $partition->user->username ?? 'Inconnu' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Date d'importation</p>
                        <p class="text-white font-medium">{{ $partition->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Arrangements</p>
                        <p class="text-purple-400 font-bold text-lg">{{ $partition->arrangements_count }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500 mb-1">Description</p>
                        <p class="text-gray-300 italic">{{ $partition->description ?? 'Aucune description fournie.' }}</p>
                    </div>
                </div>

                {{-- ZONE D'ACTIONS (Modifier / Supprimer) --}}
                @auth
                    <div class="flex flex-wrap gap-4 border-t border-white/10 pt-6">

                        {{-- 1. BOUTON MODIFIER (Toujours visible si on a les droits) --}}
                        @can('update', $partition)
                            <a href="{{ route('partitions.edit', $partition) }}" class="px-5 py-2 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white transition font-medium text-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Modifier
                            </a>
                        @endcan

                        {{-- 2. BOUTON SUPPRIMER (Conditionnel) --}}
                        @can('delete', $partition)
                            @if($partition->arrangements_count === 0)
                                {{-- Cas : Pas d'arrangements -> Suppression autorisée --}}
                                <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Attention : Action irréversible. Confirmer ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-5 py-2 rounded-lg bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white transition font-medium text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Supprimer
                                    </button>
                                </form>
                            @else
                                {{-- Cas : Arrangements existants -> Suppression bloquée (Cadenas) --}}
                                <div class="px-5 py-2 rounded-lg bg-yellow-500/10 text-yellow-600 border border-yellow-500/20 text-xs font-semibold flex items-center gap-2 cursor-not-allowed opacity-75" title="Suppression impossible car des arrangements sont liés à cette partition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    Suppression bloquée
                                </div>
                            @endif
                        @endcan

                    </div>

                    {{-- Note explicative discrète si arrangements présents --}}
                    @if($partition->arrangements_count > 0 && Auth::user()->can('update', $partition))
                        <p class="mt-3 text-xs text-gray-500 italic">
                            Note : Modifier le fichier de cette partition supprimera automatiquement les arrangements ci-dessous.
                        </p>
                    @endif
                @endauth

            </div>
        </div>

        {{-- SECTION ARRANGEMENTS --}}
        <div class="mb-8 flex items-end justify-between">
            <h2 class="text-3xl font-bold text-white tracking-tight flex items-center gap-3">
                <span class="text-purple-500"></span> Arrangements
            </h2>

            @if(auth()->check() && (auth()->user()->role === 'arrangeur' || auth()->user()->role === 'administrateur'))
                <a href="#" class="bg-purple-600 hover:bg-purple-500 text-white px-5 py-2 rounded-full font-bold shadow-lg shadow-purple-600/20 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvel arrangement
                </a>
            @endif
        </div>

        @if($partition->arrangements->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($partition->arrangements as $arrangement)
                    <x-card-arrangement :arrangement="$arrangement" />
                @endforeach
            </div>
        @else
            <div class="bg-[#181818] border border-white/5 rounded-xl p-12 text-center">
                <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Aucun arrangement pour le moment</h3>
                <p class="text-gray-400">Soyez le premier à proposer votre version de cette œuvre </p>
            </div>
        @endif

    </div>
</x-layout.app>
