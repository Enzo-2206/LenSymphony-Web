<x-header />

<x-layout.guest>

    <h2 class="text-3xl font-bold mb-6 text-center text-white">Mot de passe oublié</h2>

    <p class="text-gray-400 text-sm text-center mb-6">
        Entrez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
    </p>

    {{-- Affichage des messages de succès (envoyé par le contrôleur) --}}
    @if (session('status'))
        <div class="bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 rounded mb-6 text-sm text-center">
            {{ session('status') }}
        </div>
    @endif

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

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="font-semibold text-gray-300 text-sm">Adresse email <span class="text-purple-500">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 text-white placeholder-gray-500 transition focus:ring focus:ring-purple-500/20"
                placeholder="nom@exemple.com"
            >
        </div>

        <button type="submit" class="w-full bg-purple-500 text-black font-bold py-3 rounded-full hover:bg-purple-400 transition transform hover:scale-[1.02]">
            Envoyer le lien
        </button>
    </form>

    <div class="mt-6 text-center">
        <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-white hover:underline transition">
            Retour à la connexion
        </a>
    </div>

</x-layout.guest>

<x-footer />
