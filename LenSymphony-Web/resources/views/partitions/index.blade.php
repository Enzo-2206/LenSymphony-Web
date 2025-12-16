<x-layout.app>
    <div class="container mx-auto px-6 py-10">
        <form method="GET" action="{{ route('partitions.index') }}" class="flex flex-col md:flex-row justify-center items-center gap-4 mb-10">


        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <h1 class="text-3xl font-bold text-white">
                Partitions disponibles
            </h1>

            <input
                type="text"
                name="search"
                placeholder="Rechercher une partition..."
                value="{{ request('search') }}"
                class="border border-gray-600 rounded-xl px-4 py-2 w-full md:w-1/3 shadow focus:outline-none focus:ring focus:ring-purple-600 text-white bg-[#181818]"
            >

            <select name="genre"
                    class="border border-gray-600 rounded-xl px-4 py-2 w-full md:w-auto shadow focus:outline-none focus:ring focus:ring-purple-600 text-white bg-[#181818] cursor-pointer">
                <option value="">Tous les genres</option>
                @foreach($genres as $genre)
                    <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                        {{ $genre }}
                    </option>
                @endforeach
            </select>

            <button
                type="submit"
                class="bg-purple-600 text-white px-6 py-2 rounded-xl hover:bg-purple-500 transition font-bold shadow-lg"
            >
                Rechercher
            </button>

            @if(request('search') || request('genre'))
                <a href="{{ route('partitions.index') }}" class="text-gray-400 hover:text-white underline text-sm">
                    Effacer les filtres
                </a>
            @endif
        </form>
        <h1 class="text-3xl font-bold mb-8 text-white">
            Partitions disponibles
        </h1>


            <div class="flex gap-4 items-center w-full md:w-auto">
                <form method="GET" action="{{ route('partitions.index') }}" class="flex-1">
                    <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}"
                           class="w-full bg-[#181818] border border-white/10 rounded-lg px-4 py-2 text-white focus:border-purple-500 outline-none">
                </form>

                @auth
                    @if(Auth::user()->isArrangeur())
                        <a href="{{ route('partitions.create') }}" class="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 whitespace-nowrap shadow-lg shadow-purple-500/20">
                            <span>+ Créer</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($partitions as $partition)
                <x-partition-card :partition="$partition"/>
            @empty
                <div class="col-span-full text-center text-gray-500 py-12">
                    Aucune partition ne correspond à votre recherche.
                </div>
            @endforelse
        </div>

    </div>
</x-layout.app>
