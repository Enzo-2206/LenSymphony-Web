<x-layout.app>
    <div class="container mx-auto px-6 py-10">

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
