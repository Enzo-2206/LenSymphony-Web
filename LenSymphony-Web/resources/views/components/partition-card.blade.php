@props(['partition'])
<div class="bg-[#181818] border border-white/10 rounded-lg overflow-hidden hover:bg-[#282828] transition duration-300 group flex flex-col h-full relative shadow-lg">
    {{-- If the user is logged in, they can click to see the details. Otherwise, they are redirected to the login page --}}
    <a href="{{ auth()->check() ? route('partitions.show', $partition) : route('login') }}" class="block flex-grow">

        <div class="relative aspect-square w-full overflow-hidden bg-black">
            <img src="https://picsum.photos/seed/{{ $partition->id }}/400/400"
                 alt="{{ $partition->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-80 group-hover:opacity-100">

            <div class="absolute top-2 right-2 bg-purple-600/90 backdrop-blur-md text-[10px] font-bold text-white px-2 py-1 rounded-full uppercase tracking-wide shadow-md">
                {{ $partition->genre }}
            </div>
        </div>

        <div class="p-4">
            <h3 class="text-white font-bold truncate text-lg mb-1 group-hover:text-purple-400 transition-colors">
                {{ $partition->title }}
            </h3>
            <p class="text-gray-400 text-sm truncate mb-4">
                {{ $partition->composer }}
            </p>

            <div class="flex justify-between items-center text-xs text-gray-500 border-t border-white/5 pt-3">
                <span>Ajouté en {{ $partition->created_at->format('d/m/Y') }}</span>

                <div class="flex items-center gap-1" title="Number of arrangements">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2c1.657 0 3 .895 3 2zM9 10l12-3"/></svg>
                    <span class="font-medium text-gray-300">
                        {{ $partition->arrangements_count }}
                    </span>
                </div>
            </div>
        </div>
    </a>

        <div class="px-4 pb-4 pt-0 flex gap-2 justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">

            @can('update', $partition)
                <a href="{{ route('partitions.edit', $partition) }}"
                   class="bg-blue-600/20 text-blue-400 hover:bg-blue-600 hover:text-white p-2 rounded-full transition-colors"
                   title="Modifier">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </a>
            @endcan

            @can('delete', $partition)
                <form action="{{ route('partitions.destroy', $partition) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this partition?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-600/20 text-red-400 hover:bg-red-600 hover:text-white p-2 rounded-full transition-colors"
                            title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            @endcan
        </div>
    </a>
</div>
