<x-layout.app>

    <div class="max-w-4xl mx-auto space-y-8 py-10">

        @if(session('alert.message'))
            <div class="p-4 rounded-lg border {{ session('alert.type') === 'success' ? 'bg-green-900/50 border-green-500 text-green-200' : 'bg-red-900/50 border-red-500 text-red-200' }}">
                {{ session('alert.message') }}
            </div>
        @endif

        <div class="bg-[#181818] border border-white/10 rounded-2xl overflow-hidden shadow-2xl relative">

            <div class="h-40 w-full relative overflow-hidden bg-gradient-to-r from-purple-900 to-black">
                <div class="absolute inset-0 bg-gradient-to-t from-[#181818] to-transparent"></div>
            </div>

            <div class="relative px-8 pb-8 -mt-16">
                <div class="flex flex-col md:flex-row justify-between items-end gap-6">

                    <div class="flex items-end gap-6">
                        <div class="w-32 h-32 rounded-full border-4 border-[#181818] bg-purple-600 flex items-center justify-center text-4xl font-bold shadow-xl text-white">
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

                    <a href="{{ route('profil.edit') }}" class="mb-2 bg-white/5 hover:bg-white/10 border border-white/10 text-white font-semibold py-2 px-6 rounded-full transition flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Modifier le profil
                    </a>
                </div>

                <div class="mt-8 flex gap-8 border-t border-white/5 pt-6">
                    <div>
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

        <div class="mt-12">
            <h3 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                <span class="bg-purple-600 w-2 h-8 rounded-full"></span>
                Partitions créées
            </h3>

            @if($user->partitions->count() > 0)
                <div class="grid grid-cols-1 gap-4">
                    @foreach($user->partitions as $partition)
                        <div class="bg-[#181818] border border-white/10 hover:border-purple-500/50 rounded-xl p-5 flex items-center justify-between transition group">

                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-lg bg-white/5 flex items-center justify-center text-purple-500 min-w-[3rem]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-white group-hover:text-purple-400 transition">{{ $partition->title }}</h4>
                                    <p class="text-sm text-gray-400">{{ $partition->composer }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-6">

                                <div class="hidden sm:flex flex-col items-end">
                                    <span class="text-xs text-gray-500 uppercase">Arrangements</span>
                                    <span class="text-white font-mono">{{ $partition->arrangements->count() }}</span>
                                </div>

                                <a href="{{ route('partitions.show', $partition) }}" class="p-2 rounded-full bg-white/5 text-gray-400 hover:text-white hover:bg-purple-600 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-[#181818] border border-dashed border-white/10 rounded-xl p-10 text-center">
                    <p class="text-gray-400 mb-4">Vous n'avez pas encore créé de partition.</p>
                </div>
            @endif
        </div>

    </div>


</x-layout.app>
