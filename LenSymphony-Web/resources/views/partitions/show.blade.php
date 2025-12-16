<x-layout.app>
    <div class="container mx-auto px-6 py-12">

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

                @if(auth()->check() && $partition->arrangements_count === 0)
                    <div class="flex gap-4 border-t border-white/10 pt-6">
                        @can('update', $partition)
                            <a href="{{ route('partitions.edit', $partition) }}" class="px-5 py-2 rounded-lg bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white transition font-medium text-sm flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Modifier
                            </a>
                        @endcan

                        @can('delete', $partition)
                            <form action="{{ route('partitions.destroy', $partition) }}" method="POST" onsubmit="return confirm('Attention : Action irréversible. Confirmer ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-5 py-2 rounded-lg bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white transition font-medium text-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Supprimer
                                </button>
                            </form>
                        @endcan
                    </div>
                @elseif(auth()->check() && $partition->arrangements_count > 0 && (Auth::user()->can('update', $partition) || Auth::user()->can('delete', $partition)))
                    <div class="mt-4 p-3 bg-yellow-500/10 border border-yellow-500/20 rounded-lg text-yellow-500 text-sm flex items-start gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p>Cette partition possède des arrangements. Elle ne peut être ni modifiée ni supprimée tant que des arrangements y sont liés.</p>
                    </div>
                @endif
            </div>
        </div>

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
