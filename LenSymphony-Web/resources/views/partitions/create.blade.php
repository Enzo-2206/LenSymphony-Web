<x-layout.app>
    <div class="max-w-2xl mx-auto px-6 py-10">

        <h2 class="text-3xl font-bold mb-8 text-center text-white">Créer une nouvelle partition</h2>

        @if ($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('partitions.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-[#1a1a1a] p-6 rounded-xl border border-[#333]">
                <h3 class="text-xl text-purple-500 font-bold mb-4">Informations de l'œuvre</h3>

                <div class="space-y-5">

                    <div>
                        <label class="font-semibold text-gray-300 text-sm">Titre de l'œuvre :</label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
                            placeholder="Ex: La Bohème"
                        >
                    </div>

                    <div>
                        <label class="font-semibold text-gray-300 text-sm">Compositeur :</label>
                        <input
                            type="text"
                            name="composer"
                            value="{{ old('composer') }}"
                            required
                            class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
                            placeholder="Ex: Charles Aznavour"
                        >
                    </div>

                    <div>
                        <label class="font-semibold text-gray-300 text-sm">Description / Notes :</label>
                        <textarea
                            name="description"
                            rows="4"
                            class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
                            placeholder="Détails sur la tonalité, le contexte, etc."
                        >{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-[#1a1a1a] p-6 rounded-xl border border-[#333]">
                <h3 class="text-xl text-purple-500 font-bold mb-4">Fichier principal</h3>

                <div>
                    <label class="font-semibold text-gray-300 text-sm block mb-2">Partition complète (XML) :</label>
                    <input
                        type="file"
                        name="score_pdf"
                        accept=".xml"
                        required
                        class="block w-full text-sm text-gray-400
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-full file:border-0
                            file:text-sm file:font-semibold
                            file:bg-purple-500 file:text-black
                            hover:file:bg-purple-400
                            cursor-pointer bg-[#282828] rounded-lg border border-transparent focus:border-purple-500 p-2"
                    >
                    <p class="text-xs text-gray-500 mt-2">Format PDF uniquement. Max 10Mo.</p>
                </div>
            </div>


            <div class="bg-[#1a1a1a] p-6 rounded-xl border border-dashed border-gray-600">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl text-white font-bold">Ajouter un arrangement</h3>
                    <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded">Optionnel</span>
                </div>

                <p class="text-gray-400 text-sm mb-4">
                    Si vous disposez déjà d'un arrangement spécifique pour cette partition, vous pouvez l'ajouter ici.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="font-semibold text-gray-300 text-sm">Nom de l'arrangement :</label>
                        <input
                            type="text"
                            name="arrangement_name"
                            class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 text-white text-sm"
                            placeholder="Ex: Version Piano Solo"
                        >
                    </div>
                    <div>
                        <label class="font-semibold text-gray-300 text-sm block mb-1">Fichier de l'arrangement :</label>
                        <input
                            type="file"
                            name="arrangement_pdf"
                            accept=".pdf"
                            class="block w-full text-xs text-gray-400
                                file:mr-2 file:py-2 file:px-3
                                file:rounded-full file:border-0
                                file:bg-gray-600 file:text-white
                                hover:file:bg-gray-500
                                cursor-pointer bg-[#282828] rounded-lg p-2"
                        >
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button
                    type="submit"
                    class="w-full bg-purple-500 text-black font-bold py-4 rounded-full hover:bg-purple-400 hover:scale-[1.01] transition transform duration-200 shadow-lg shadow-purple-500/20"
                >
                    Enregistrer la partition
                </button>
            </div>

        </form>

    </div>
</x-layout.app>
