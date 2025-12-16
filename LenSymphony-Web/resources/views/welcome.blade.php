<x-layout.app>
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($partitions as $partition)
                    <x-partition-card :partition="$partition" />
                @endforeach
            </div>
        </div>

    </div>
</x-layout.app>
