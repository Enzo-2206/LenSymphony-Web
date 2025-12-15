<x-layout>
    <div class="container mx-auto px-6 py-8">

        <div class="text-center mb-12 mt-4">
            <h1 class="text-4xl md:text-6xl font-black text-white mb-4 tracking-tighter">
                Bienvenue sur LenSymphony</span>
            </h1>
            <p class="text-gray-400 text-lg">La plateforme pour gérer et écouter vos partitions.</p>
        </div>

        <div class="mb-10">
            <h2 class="text-2xl font-bold text-white mb-6 tracking-tight text-center">
                Les plus populaires
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($partitions as $partition)
                    <div class="bg-[#181818] p-4 rounded-md hover:bg-[#282828] transition duration-300 group cursor-pointer">

                        <div class="relative aspect-square mb-4 shadow-lg rounded-md overflow-hidden">
                            <img src="https://picsum.photos/seed/{{ $partition->id }}/300/300"
                                 alt="{{ $partition->title }}"
                                 class="w-full h-full object-cover">
                        </div>

                        <h3 class="text-white font-bold truncate text-base mb-1">{{ $partition->title }}</h3>
                        <p class="text-gray-400 text-sm truncate line-clamp-2">Par {{ $partition->composer }}</p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-layout>
