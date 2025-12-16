<x-layout.app>
    <div class="max-w-3xl mx-auto py-12 px-4">

        <div class="bg-[#181818] border border-white/10 rounded-2xl p-8 shadow-2xl">
            <h1 class="text-3xl font-bold text-white mb-6">Modifier la partition</h1>

            <form action="{{ route('partitions.update', $partition) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Titre --}}
                <div>
                    <label class="block text-gray-400 mb-2 text-sm font-semibold">Titre</label>
                    <input type="text" name="title" value="{{ old('title', $partition->title) }}"
                           class="w-full bg-[#0a0a0a] border border-white/10 rounded-lg px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Compositeur & Genre --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-400 mb-2 text-sm font-semibold">Compositeur</label>
                        <input type="text" name="composer" value="{{ old('composer', $partition->composer) }}"
                               class="w-full bg-[#0a0a0a] border border-white/10 rounded-lg px-4 py-3 text-white focus:border-purple-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-gray-400 mb-2 text-sm font-semibold">Genre</label>
                        <select name="genre" class="w-full bg-[#0a0a0a] border border-white/10 rounded-lg px-4 py-3 text-white focus:border-purple-500 outline-none transition">
                            @foreach(['Classique', 'Jazz', 'Pop', 'Rock', 'Baroque', 'Film'] as $g)
                                <option value="{{ $g }}" {{ $partition->genre == $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-gray-400 mb-2 text-sm font-semibold">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full bg-[#0a0a0a] border border-white/10 rounded-lg px-4 py-3 text-white focus:border-purple-500 outline-none transition">{{ old('description', $partition->description) }}</textarea>
                </div>

                {{-- FICHIER (Zone critique) --}}
                <div class="p-4 rounded-lg bg-yellow-500/5 border border-yellow-500/20">
                    <label class="block text-yellow-500 mb-2 text-sm font-bold">Remplacer le fichier (Optionnel)</label>

                    <div class="text-xs text-gray-400 mb-3">
                        Fichier actuel : <a href="{{ Storage::url($partition->musicxml_file) }}" target="_blank" class="text-purple-400 hover:underline">Voir le fichier</a>
                    </div>

                    <input type="file" name="musicxml_file" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-600/20 file:text-yellow-500 hover:file:bg-yellow-600/30 cursor-pointer">

                    @if($partition->arrangements_count > 0)
                        <div class="mt-3 flex items-start gap-2 text-yellow-600 text-xs bg-yellow-900/10 p-2 rounded">
                            <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <p><strong>Attention :</strong> Cette partition possède {{ $partition->arrangements_count }} arrangement(s). Si vous téléchargez un nouveau fichier, tous les arrangements seront automatiquement supprimés.</p>
                        </div>
                    @endif
                </div>

                {{-- Boutons --}}
                <div class="flex justify-end gap-4 pt-4">
                    <a href="{{ route('partitions.show', $partition) }}" class="px-6 py-2 rounded-lg text-gray-400 hover:text-white transition">Annuler</a>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold shadow-lg shadow-purple-600/20 transition">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout.app>
