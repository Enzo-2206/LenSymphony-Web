<x-layout.app>
    <div class="container mx-auto px-6 py-12">

        <div class="mb-6">
            <a href="{{ route('partitions.show', $arrangement->partition) }}" class="text-gray-400 hover:text-purple-400 transition flex items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour à la partition "{{ $arrangement->partition->title }}"
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-1 space-y-6">

                <div class="bg-[#181818] border border-white/10 rounded-2xl p-6 shadow-2xl relative overflow-hidden">
                    <div class="text-center mb-6">
                        <div class="w-24 h-24 mx-auto bg-gray-800 rounded-full flex items-center justify-center mb-4 shadow-lg border border-white/5">
                            <svg class="w-10 h-10 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" /></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">{{ $arrangement->title }}</h2>
                        <p class="text-purple-400 text-sm">Arrangé par {{ $arrangement->user->username }}</p>
                    </div>

                    <div class="flex flex-col gap-3">
                        @can('play', $arrangement)
                            <button class="w-full bg-purple-600 hover:bg-purple-500 text-white py-3 rounded-xl font-bold shadow-lg shadow-purple-900/20 transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" /></svg>
                                Jouer l'arrangement
                            </button>

                            <button class="w-full bg-[#2a2a2a] hover:bg-[#333] border border-white/10 text-white py-3 rounded-xl font-bold transition flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Générer & Télécharger
                            </button>
                        @else
                            <div class="text-center p-4 bg-white/5 rounded-xl border border-white/5">
                                <p class="text-gray-400 text-sm">Connectez-vous pour écouter.</p>
                                <a href="{{ route('login') }}" class="text-purple-400 hover:text-white underline text-sm mt-2 block">Se connecter</a>
                            </div>
                        @endcan
                    </div>
                </div>

                <div class="bg-[#181818] border border-white/10 rounded-2xl p-4 flex justify-around">
                    <button class="flex items-center gap-2 text-gray-400 hover:text-green-400 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                        <span class="font-bold">{{ $arrangement->likes_count }}</span>
                    </button>

                    <button class="flex items-center gap-2 text-gray-400 hover:text-red-400 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.095c.5 0 .905-.405.905-.905 0-.714.211-1.412.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"/></svg>
                        <span class="font-bold">{{ $arrangement->dislikes_count }}</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-8">

                <div class="bg-[#181818] border border-white/10 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-4">Description</h3>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $arrangement->description ?? 'Aucune description fournie pour cet arrangement.' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-4 border-t border-white/5 pt-4">
                        Créé le {{ $arrangement->created_at->format('d/m/Y') }}
                    </p>
                </div>

                <div class="bg-[#181818] border border-white/10 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                        Instruments & Pistes
                    </h3>

                    @if($arrangement->tracks && $arrangement->tracks->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($arrangement->tracks as $track)
                                <div class="bg-white/5 p-3 rounded-lg flex items-center gap-3 border border-white/5">
                                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                    {{-- On affiche instrument_name ou instrument selon votre BDD --}}
                                    <span class="text-gray-200 font-medium">{{ $track->instrument_name ?? $track->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 italic">Aucune information sur les pistes.</p>
                    @endif
                </div>

                

            </div>
        </div>
    </div>
</x-layout.app>
