<x-layout.app-centered>
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-3xl font-bold mb-6 text-gray-900">Contactez-nous</h1>

        <form action="#" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Votre email</label>
                <input type="email" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" placeholder="vous@exemple.com">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border" placeholder="Votre message..."></textarea>
            </div>

            <button type="button" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">
                Envoyer le message
            </button>
        </form>
    </div>
</x-layout.app-centered>
