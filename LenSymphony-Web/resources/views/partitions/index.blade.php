<x-layout.app>
    <div class="container mx-auto px-6 py-10">
        <form method="GET" action="{{ route('films.index') }}" class="flex justify-center mb-8">
            <input
                type="text"
                name="search"
                placeholder="Rechercher un film..."
                value="{{ $search ?? '' }}"
                class="border border-gray-300 rounded-xl px-4 py-2 w-1/3 shadow focus:outline-none focus:ring focus:ring-red-600 text-white bg-transparent"
            >
            <button
                type="submit"
                class="ml-4 bg-purple-600 text-white px-4 py-2 rounded-xl hover:bg-red-900 transition"
            >
                Rechercher
            </button>
        </form>
        <h1 class="text-3xl font-bold mb-8 text-white">
            Partitions disponibles
        </h1>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($partitions as $partition)
                <x-partition-card :partition="$partition"/>
            @endforeach
        </div>

    </div>
</x-layout.app>
