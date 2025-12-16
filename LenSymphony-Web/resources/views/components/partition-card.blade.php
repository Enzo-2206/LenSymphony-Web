@props(['partition'])

<div class="relative w-full h-full group cursor-pointer bg-gray-800 rounded-2xl overflow-hidden">
    <img
        src="https://picsum.photos/seed/{{ $partition->id }}/400/400"
        alt="{{ $partition->title }}"
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
    >

    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center text-center p-4">
        <h3 class="text-xl font-bold text-white">{{ $partition->title }}</h3>
        <p class="text-gray-300 text-sm mb-4">{{ $partition->composer }}</p>

        <button class="bg-green-500 text-black rounded-full p-3 hover:scale-110 transition shadow-lg">
            <svg class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z"/>
            </svg>
        </button>
    </div>
</div>
