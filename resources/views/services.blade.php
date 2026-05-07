<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Nos Services') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Solutions Innovantes pour Votre Succès</h3>
                <p class="mt-4 text-xl text-gray-500">Nous offrons une gamme complète de services adaptés à vos besoins.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 transition hover:shadow-xl hover:-translate-y-1 duration-300">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Développement Web</h4>
                    <p class="text-gray-500 leading-relaxed">Création de sites web modernes, réactifs et performants utilisant les dernières technologies.</p>
                </div>

                <!-- Service 2 -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 transition hover:shadow-xl hover:-translate-y-1 duration-300">
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Applications Mobiles</h4>
                    <p class="text-gray-500 leading-relaxed">Conception d'applications mobiles intuitives pour iOS et Android afin de toucher vos clients partout.</p>
                </div>

                <!-- Service 3 -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 transition hover:shadow-xl hover:-translate-y-1 duration-300">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Design UI/UX</h4>
                    <p class="text-gray-500 leading-relaxed">Interfaces utilisateur magnifiques et expériences utilisateur fluides centrées sur l'humain.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
