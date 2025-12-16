<x-layout.app>
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-2xl mx-auto bg-[#181818] border border-white/10 rounded-2xl p-8 shadow-2xl">

            <h1 class="text-3xl font-bold text-white mb-6">Nouvel Arrangement</h1>

            <form action="{{ route('arrangements.store') }}" method="POST">
                @csrf
                <input type="hidden" name="partition_id" value="{{ $partition->id }}">

                <div class="mb-4">
                    <label class="block text-gray-300 font-bold mb-2">Titre</label>
                    <input type="text" name="title" class="w-full bg-black/30 border border-white/10 rounded-xl p-3 text-white focus:border-purple-500 outline-none" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2">Description</label>
                    <textarea name="description" rows="3" class="w-full bg-black/30 border border-white/10 rounded-xl p-3 text-white focus:border-purple-500 outline-none"></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-300 font-bold mb-2">Instruments utilisés</label>
                    <div id="tracks-wrapper" class="space-y-3">
                        <div class="flex gap-2">
                            <input type="text" name="instruments[]" placeholder="Ex: Piano, Guitare..." class="w-full bg-black/30 border border-white/10 rounded-lg p-3 text-white text-sm" required>
                        </div>
                    </div>
                    <button type="button" onclick="addTrackInput()" class="mt-2 text-purple-400 text-sm hover:text-white flex items-center gap-1">
                        + Ajouter un autre instrument
                    </button>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
                    <a href="{{ route('partitions.show', $partition) }}" class="text-gray-400 py-2 px-4">Annuler</a>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-500 text-white px-6 py-2 rounded-xl font-bold">Créer</button>
                </div>
            </form>
        </div>
    </div>
</x-layout.app>
