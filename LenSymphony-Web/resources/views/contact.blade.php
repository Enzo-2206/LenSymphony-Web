<x-layout.app>
    <div class="min-h-[80vh] flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-xl bg-[#181818] border border-white/10 rounded-2xl p-8 shadow-2xl relative overflow-hidden group">

            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-purple-600/20 blur-[60px] rounded-full pointer-events-none group-hover:bg-purple-600/30 transition duration-700"></div>

            <div class="relative z-10">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-bold text-white mb-2 flex items-center justify-center gap-3">
                        <svg class="w-8 h-8 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Contactez-nous
                    </h1>
                    <p class="text-gray-400 text-sm">
                        Une question, une suggestion ou un problème ?<br>
                        Notre équipe vous répondra dans les plus brefs délais.
                    </p>
                </div>

                <form action="#" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Votre adresse email</label>
                        <input type="email" name="email" required placeholder="vous@exemple.com"
                               class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white placeholder-gray-600 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition shadow-inner">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Votre message</label>
                        <textarea name="message" rows="5" required placeholder="Dites-nous tout..."
                                  class="w-full bg-[#282828] border border-gray-700 rounded-lg p-3 text-white placeholder-gray-600 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none transition shadow-inner resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-500 text-white font-bold py-3 px-4 rounded-full shadow-lg shadow-purple-500/20 transition transform hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                        <span>Envoyer le message</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-layout.app>
