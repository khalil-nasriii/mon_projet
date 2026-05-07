<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Contactez-nous') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <!-- Info Section -->
                    <div class="p-12 bg-blue-600 text-white">
                        <h3 class="text-3xl font-bold mb-6">Restons en contact</h3>
                        <p class="text-blue-100 mb-12 text-lg">Vous avez un projet en tête ou une question ? Notre équipe est là pour vous aider.</p>
                        
                        <div class="space-y-6">
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-blue-500 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <span>contact@monprojet.com</span>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-blue-500 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <span>+33 1 23 45 67 89</span>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="p-3 bg-blue-500 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </div>
                                <span>Paris, France</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Section -->
                    <div class="p-12">
                        <form action="#" method="POST" class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                <input type="text" class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 bg-gray-50" placeholder="Jean Dupont">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 bg-gray-50" placeholder="jean@example.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                                <textarea rows="4" class="w-full rounded-2xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 bg-gray-50" placeholder="Comment pouvons-nous vous aider ?"></textarea>
                            </div>
                            <button type="button" class="w-full py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                                Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
