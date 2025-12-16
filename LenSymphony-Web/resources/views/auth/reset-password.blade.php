<x-header />

<x-layout.guest>
    <h2 class="text-2xl font-bold mb-6 text-center text-white">Nouveau mot de passe</h2>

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

    {{-- CORRECTION ICI : action="{{ route('password.update') }}" --}}
    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        {{-- IMPORTANT : Le Token de sécurité (caché) --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="font-semibold text-gray-300 text-sm">Adresse mail :</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required
                   class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 text-white placeholder-gray-500 transition focus:ring focus:ring-purple-500/20">
        </div>

        <div>
            <label class="font-semibold text-gray-300 text-sm">Nouveau mot de passe :</label>
            <input type="password" name="password" required autofocus
                   class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 text-white placeholder-gray-500 transition focus:ring focus:ring-purple-500/20">
        </div>

        <div>
            <label class="font-semibold text-gray-300 text-sm">Confirmez le mot de passe :</label>
            <input type="password" name="password_confirmation" required
                   class="w-full bg-[#282828] border border-transparent focus:border-purple-500 rounded p-3 mt-1 text-white placeholder-gray-500 transition focus:ring focus:ring-purple-500/20">
        </div>

        <button type="submit" class="w-full bg-purple-500 text-black font-bold py-3 rounded-full hover:bg-purple-400 transition transform hover:scale-[1.02] mt-2">
            Réinitialiser le mot de passe
        </button>
    </form>
</x-layout.guest>
