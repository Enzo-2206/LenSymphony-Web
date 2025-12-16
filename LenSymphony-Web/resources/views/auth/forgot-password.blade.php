@extends('accueil')

@section('title', 'Mot de passe oublié')

@section('content')
    <div class="max-w-md mx-auto bg-white p-8 mt-10 rounded-xl shadow-lg">
        <h2 class="text-3xl font-bold mb-6 text-center text-black">Mot de passe oublié</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc ml-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div>
                <label for="email" class="font-semibold text-black">Adresse email <span class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full border rounded p-2 mt-1 focus:ring focus:ring-red-300 text-black @error('email') border-red-500 @enderror">
            </div>

            <button type="submit" class="w-full bg-red-800 text-white py-2 rounded hover:bg-red-900 transition mt-4">
                Envoyer le lien
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-red-800 hover:underline">Retour à la connexion</a>
        </div>
    </div>
@endsection
