<x-layout.app>

    <div class="max-w-4xl mx-auto space-y-8">

        {{-- Affichage des messages Flash (Succès/Erreur) --}}
        @if(session('alert.message'))
            <div class="p-4 rounded-lg border {{ session('alert.type') === 'success' ? 'bg-green-900/50 border-green-500 text-green-200' : 'bg-red-900/50 border-red-500 text-red-200' }}">
                {{ session('alert.message') }}
            </div>
        @endif

        {{-- CARTE PROFIL --}}
        <div class="bg-[#181818] border border-white/10 rounded-2xl overflow-hidden shadow-2xl relative group">

            {{-- Bannière décorative --}}
            <div class="h-40 w-full relative overflow-hidden bg-gradient-to-r from-purple-900 to-black">
                <div class="absolute inset-0 bg-gradient-to-t from-[#181818] to-transparent"></div>
            </div>

            <div class="relative px-8 pb-8 -mt-16">
                <div class="flex flex-col md:flex-row justify-between items-end gap-6">

                    {{-- Avatar / Info --}}
                    <div class="flex items-end gap-6">
                        {{-- Avatar généré --}}
                        <div class="w-32 h-32 rounded-full border-4 border-[#181818] bg-purple-600 flex items-center justify-center text-4xl font-bold shadow-xl">
                            {{ substr($user->username, 0, 1) }}
                        </div>

                        <div class="mb-2">
                            <h1 class="text-3xl font-bold text-white">{{ $user->username }}</h1>
                            <p class="text-purple-400 text-sm">{{ $user->email }}</p>
                            <span class="inline-block mt-2 px-3 py-1 text-xs font-bold rounded-full bg-white/10 text-gray-300 border border-white/5">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>

                    {{-- Bouton Modifier --}}
                    <a href="{{ route('profil.edit') }}" class="mb-4 bg-white/5 hover:bg-white/10 border border-white/10 text-white font-semibold py-2 px-6 rounded-full transition flex items-center gap-2 group-hover:border-purple-500/50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Modifier le profil
                    </a>
                </div>

                {{-- Statistiques --}}
                <div class="mt-8 flex gap-8 border-t border-white/5 pt-6">
                    <div>
                        {{-- On utilise la relation définie dans User.php --}}
                        <span class="block text-2xl font-bold text-white">{{ $user->partitions->count() }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wider">Partitions</span>
                    </div>
                    <div>
                        <span class="block text-2xl font-bold text-white">{{ $user->created_at->format('d/m/Y') }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wider">Membre depuis</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-layout.app>
