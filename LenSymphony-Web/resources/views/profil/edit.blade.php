@extends('welcome')

@section('title', 'Modifier mon profil')

@section('content')
    <div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md text-black">
        <h2 class="text-2xl font-bold mb-6 text-center">Modifier mon profil</h2>

        <!-- Formulaire informations générales -->
        <form method="POST" action="{{ route('profil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-2">Nom</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2 border rounded-lg text-black">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">Prénom</label>
                <input type="text" name="firstname" value="{{ old('firstname', $user->firstname) }}" class="w-full px-4 py-2 border rounded-lg text-black">
                @error('firstname') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2 border rounded-lg text-black">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition duration-200">
                Mettre à jour mon profil
            </button>
        </form>

        <!-- Formulaire changement de mot de passe -->
        <form method="POST" action="{{ route('profil.updatePassword') }}" class="mt-6">
            @csrf
            @method('PUT')

            <h3 class="text-xl font-semibold mb-4">Changer le mot de passe</h3>

            <div class="mb-4">
                <label class="block font-medium mb-2">Mot de passe actuel</label>
                <input type="password" name="current_password" class="w-full px-4 py-2 border rounded-lg text-black" required>
                @error('current_password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">Nouveau mot de passe</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg text-black" required>
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg text-black" required>
            </div>

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition duration-200">
                Mettre à jour le mot de passe
            </button>
        </form>
    </div>
@endsection
