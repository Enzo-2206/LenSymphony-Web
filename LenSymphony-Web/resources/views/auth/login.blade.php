<x-header />

<x-layout.guest>

    <h2 class="text-3xl font-bold mb-6 text-center text-white">Connexion</h2>

    <p class="text-center text-gray-400 mb-6 text-sm">
        Pas encore inscrit ?
        <a href="{{ route('register') }}" class="text-purple-500 font-semibold hover:underline hover:text-purple-400">
            Inscrivez-vous ici
        </a>
    </p>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded mb-6 text-sm">
            <ul class="list-disc ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="font-semibold text-gray-300 text-sm">Adresse mail :</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-green-500/20 text-white placeholder-gray-500 transition"
                placeholder="nom@exemple.com"
            >
        </div>

        <div>
            <div class="flex justify-between items-center">
                <label class="font-semibold text-gray-300 text-sm">Mot de passe :</label>
                <a href="#" class="text-xs text-purple-500 hover:underline hover:text-purple-400">
                    Mot de passe oublié ?
                </a>
            </div>

            <input
                type="password"
                name="password"
                required
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 focus:ring focus:ring-green-500/20 text-white placeholder-gray-500 transition"
                placeholder="••••••••"
            >
        </div>

        <div class="flex items-center gap-2">
            <input
                id="remember-me"
                name="remember"
                type="checkbox"
                class="rounded bg-[#282828] border-transparent text-purple-500 focus:ring-purple-500 focus:ring-offset-black"
            >
            <label for="remember-me" class="text-gray-300 text-sm">
                Rester connecté
            </label>
        </div>

        <button
            type="submit"
            class="w-full bg-purple-500 text-black font-bold py-3 rounded-full hover:bg-purple-400 hover:scale-[1.02] transition transform duration-200"
        >
            Se connecter
        </button>

    </form>

</x-layout.guest>

<x-footer/>
