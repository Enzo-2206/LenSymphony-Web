<x-layout.app>
    <div class="container mx-auto px-6 py-10">
        <form method="GET" action="{{ route('partitions.index') }}" class="flex flex-col md:flex-row justify-center items-center gap-4 mb-10">


        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">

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


            <div class="flex gap-4 items-center w-full md:w-auto">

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
        <h1 class="text-3xl font-bold mb-8 text-white">
            Partitions disponibles
        </h1>
        @auth
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'arrangeur')
                <a href="{{ route('partitions.create') }}"
                   class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded shadow-lg transition duration-300 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Nouvelle Partition
                </a>
            @endif
        @endauth

    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($partitions as $partition)
            <x-partition-card :partition="$partition"/>
        @endforeach
    </div>
</x-layout.app>
