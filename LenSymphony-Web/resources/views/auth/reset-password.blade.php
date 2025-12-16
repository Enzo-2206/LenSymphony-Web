@extends('accueil')

@section('title', 'Réinitialiser le mot de passe')

@section('content')
    <div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md text-black">
        <h2 class="text-2xl font-bold mb-6 text-center text-black">
            <i class="fas fa-lock-open"></i> Réinitialiser le mot de passe
        </h2>

        <p class="text-gray-800 mb-6 text-center">
            Entrez votre nouveau mot de passe ci-dessous.
        </p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Champ Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-800 font-medium mb-2">
                    Adresse email <span class="text-red-500">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-black @error('email') border-red-500 @enderror"
                    required
                    autofocus
                >
                @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Champ Nouveau mot de passe -->
            <div class="mb-4">
                <label for="password" class="block text-gray-800 font-medium mb-2">
                    Nouveau mot de passe <span class="text-red-500">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-black @error('password') border-red-500 @enderror"
                    placeholder="Minimum 8 caractères"
                    required
                >
                @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Champ Confirmation mot de passe -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-gray-800 font-medium mb-2">
                    Confirmer le mot de passe <span class="text-red-500">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-black"
                    required
                >
            </div>

            <!-- Bouton de validation -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-200"
            >
                <i class="fas fa-check"></i> Réinitialiser le mot de passe
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </div>
@endsection
