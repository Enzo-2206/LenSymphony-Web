@extends('accueil')

@section('title', 'Mon profil')

@section('content')
    <div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-lg shadow-md text-black">
        <h2 class="text-2xl font-bold mb-6 text-center">Mon profil</h2>

        <p><strong>Nom :</strong> {{ $user->name }}</p>
        <p><strong>Prénom :</strong> {{ $user->firstname }}</p>
        <p><strong>Email :</strong> {{ $user->email }}</p>²

        <div class="mt-6 flex flex-col gap-3">
            <a href="{{ route('profil.edit') }}" class="w-full text-center bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition duration-200">
                Modifier mon profil
            </a>

            <form method="POST" action="{{ route('profil.destroy') }}">
                @csrf
                @method('DELETE')
                <input type="password" name="password" placeholder="Confirmez votre mot de passe" class="w-full px-4 py-2 border rounded-lg text-black mb-2" required>
                <button type="submit" class="w-full text-center bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition duration-200">
                    Supprimer mon compte
                </button>
            </form>
        </div>
    </div>
@endsection
