<x-layout.app>
    <div class="container mx-auto px-6 py-10">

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
