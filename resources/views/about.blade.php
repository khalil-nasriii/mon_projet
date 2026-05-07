<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('À propos de nous') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="md:flex">
                    <div class="md:shrink-0">
                        <img class="h-48 w-full object-cover md:h-full md:w-96" src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1000" alt="Team working">
                    </div>
                    <div class="p-12">
                        <div class="uppercase tracking-wide text-sm text-blue-600 font-bold mb-2">Notre Histoire</div>
                        <h3 class="text-3xl font-extrabold text-gray-900 mb-6">Passionnés par l'Innovation et le Design</h3>
                        <p class="text-gray-500 text-lg leading-relaxed mb-6">
                            Fondée en 2024, notre mission est de transformer les idées complexes en expériences numériques simples et magnifiques. Nous croyons que la technologie doit être à la fois puissante et accessible.
                        </p>
                        <p class="text-gray-500 text-lg leading-relaxed">
                            Notre équipe d'experts travaille sans relâche pour repousser les limites du possible, en mettant toujours l'utilisateur au centre de chaque décision de conception.
                        </p>
                        
                        <div class="mt-10 grid grid-cols-2 gap-6">
                            <div>
                                <div class="text-3xl font-bold text-blue-600">150+</div>
                                <div class="text-gray-500 font-medium">Projets terminés</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-blue-600">50+</div>
                                <div class="text-gray-500 font-medium">Clients satisfaits</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
