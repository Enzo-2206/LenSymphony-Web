<x-layout.app>
    <div class="max-w-3xl mx-auto w-full space-y-8 pb-12">

        <h1 class="text-3xl font-bold text-white mb-8">Paramètres du compte</h1>

        {{-- Affichage des messages d'erreur globaux --}}
        @if ($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. INFORMATIONS GÉNÉRALES --}}
        <div class="bg-[#181818] border border-white/10 p-8 rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold text-purple-400 mb-6 border-b border-gray-800 pb-2">Informations personnelles</h2>

            {{-- CORRECTION ROUTE : profil.update-info --}}
            <form action="{{ route('profil.update-info') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Nom / Pseudo</label>
                    {{-- Note : On utilise 'username' ou 'name' selon votre base --}}
                    <input type="text" name="name" value="{{ old('name', $user->username ?? $user->name) }}"
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Adresse Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                </div>

                <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg transition">
                    Enregistrer les modifications
                </button>
            </form>
        </div>

        {{-- 2. SÉCURITÉ (MOT DE PASSE) --}}
        <div class="bg-[#181818] border border-white/10 p-8 rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold text-purple-400 mb-6 border-b border-gray-800 pb-2">Changer de mot de passe</h2>

            {{-- CORRECTION ROUTE : profil.update-password --}}
            <form action="{{ route('profil.update-password') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" required
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" required
                               class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Confirmer le nouveau</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                    </div>
                </div>

                <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg transition">
                    Mettre à jour le mot de passe
                </button>
            </form>
        </div>

        {{-- 3. ZONE DE DANGER (SUPPRESSION) --}}
        <div class="bg-red-900/10 border border-red-500/30 p-8 rounded-2xl">
            <h2 class="text-xl font-bold text-red-500 mb-4">Supprimer le compte</h2>
            <p class="text-gray-400 text-sm mb-6">Attention, cette action est irréversible. Toutes vos données seront effacées.</p>

            <form action="{{ route('profil.destroy') }}" method="POST" onsubmit="return confirm('Êtes-vous vraiment sûr de vouloir supprimer votre compte ?');" class="flex flex-col md:flex-row items-end gap-4">
                @csrf
                @method('DELETE')

                <div class="w-full">
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Mot de passe pour confirmer</label>
                    <input type="password" name="password" placeholder="Votre mot de passe actuel" required
                           class="w-full bg-[#282828] border border-red-500/30 rounded-lg p-3 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition">
                </div>

                <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-bold py-3 px-6 rounded-lg transition whitespace-nowrap">
                    Supprimer mon compte
                </button>
            </form>
        </div>

    </div>
</x-layout.app>
