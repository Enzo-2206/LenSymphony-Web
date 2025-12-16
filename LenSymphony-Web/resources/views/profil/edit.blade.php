<x-layout.app>
    <div class="max-w-3xl mx-auto w-full space-y-8 pb-12 pt-8 px-4">

        <h1 class="text-3xl font-bold text-white mb-8">Paramètres du compte</h1>

        @if (session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6 text-sm">
                <p class="font-bold mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#181818] border border-white/10 p-8 rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold text-purple-400 mb-6 border-b border-gray-800 pb-2">Informations personnelles</h2>

            <form action="{{ route('profil.update-info') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Nom d'utilisateur</label>

                    <input type="text"
                           name="username"
                           value="{{ old('username', $user->username) }}"
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition @error('username') border-red-500 @enderror">

                    @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Adresse Email</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition @error('email') border-red-500 @enderror">

                    @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg transition shadow-lg">
                    Enregistrer les modifications
                </button>
            </form>
        </div>

        <div class="bg-[#181818] border border-white/10 p-8 rounded-2xl shadow-xl">
            <h2 class="text-xl font-bold text-purple-400 mb-6 border-b border-gray-800 pb-2">Changer de mot de passe</h2>

            <form action="{{ route('profil.update-password') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Mot de passe actuel</label>
                    <input type="password" name="current_password" required
                           class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" required
                               class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition @error('password') border-red-500 @enderror">
                    </div>
                    <div>
                        <label class="block text-gray-300 text-sm font-semibold mb-2">Confirmer le nouveau</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition">
                    </div>
                </div>

                @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                <button type="submit" class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg transition shadow-lg">
                    Mettre à jour le mot de passe
                </button>
            </form>
        </div>

        <div class="bg-red-900/10 border border-red-500/30 p-8 rounded-2xl">
            <h2 class="text-xl font-bold text-red-500 mb-4">Supprimer le compte</h2>
            <p class="text-gray-400 text-sm mb-6">Attention, cette action est irréversible. Toutes vos données seront définitivement effacées.</p>

            <form action="{{ route('profil.destroy') }}" method="POST" onsubmit="return confirm('Êtes-vous vraiment sûr de vouloir supprimer votre compte ? Cette action est irréversible.');" class="flex flex-col md:flex-row items-end gap-4">
                @csrf
                @method('DELETE')

                <div class="w-full">
                    <label class="block text-gray-300 text-sm font-semibold mb-2">Mot de passe pour confirmer</label>
                    <input type="password" name="password" placeholder="Votre mot de passe actuel" required
                           class="w-full bg-[#282828] border border-red-500/30 rounded-lg p-3 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition">
                    @error('password', 'userDeletion')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-red-600 hover:bg-red-500 text-white font-bold py-3 px-6 rounded-lg transition whitespace-nowrap shadow-lg shadow-red-900/20">
                    Supprimer mon compte
                </button>
            </form>
        </div>

    </div>
</x-layout.app>
