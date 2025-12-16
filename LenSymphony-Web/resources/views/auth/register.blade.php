<x-header />

<x-layout.guest>

    <h2 class="text-3xl font-bold mb-6 text-center text-white">Inscription</h2>

    <p class="text-center text-gray-400 mb-6 text-sm">
        Déjà un compte ?
        <a href="{{ route('login') }}" class="text-purple-500 font-semibold hover:underline hover:text-purple-400">
            Connectez-vous ici
        </a>
    </p>

    {{-- Affichage des erreurs globales --}}
    @if ($errors->any())
        <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
            <ul class="list-disc ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register" class="space-y-4">
        @csrf

        <div>
            <label class="font-semibold text-gray-300 text-sm">Nom d'utilisateur :</label>
            <input
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                placeholder="Votre pseudo"
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
            >
            @error('username')
            <span class="text-red-400 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="font-semibold text-gray-300 text-sm">Adresse mail :</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                placeholder="nom@exemple.com"
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
            >
        </div>

        <div>
            <label class="font-semibold text-gray-300 text-sm">Mot de passe :</label>
            <input
                type="password"
                name="password"
                required
                placeholder="••••••••"
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
            >
        </div>

        <div>
            <label class="font-semibold text-gray-300 text-sm">Confirmez le mot de passe :</label>
            <input
                type="password"
                name="password_confirmation"
                required
                placeholder="••••••••"
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-purple-500/20 text-white placeholder-gray-500 transition"
            >
        </div>

        <button type="submit"
                class="w-full bg-purple-500 text-black font-bold py-3 rounded-full hover:bg-purple-400 hover:scale-[1.02] transition transform duration-200 mt-2">
            S’inscrire
        </button>
    </form>

</x-layout.guest>

<x-footer/>
