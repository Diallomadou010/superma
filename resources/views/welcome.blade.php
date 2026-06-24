<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="bg-white p-4 shadow rounded">
                    <h3>Produits</h3>
                    <p class="text-2xl font-bold">120</p>
                </div>

                <div class="bg-white p-4 shadow rounded">
                    <h3>Clients</h3>
                    <p class="text-2xl font-bold">45</p>
                </div>

                <div class="bg-white p-4 shadow rounded">
                    <h3>Fournisseurs</h3>
                    <p class="text-2xl font-bold">8</p>
                </div>

                <div class="bg-white p-4 shadow rounded">
                    <h3>Ventes</h3>
                    <p class="text-2xl font-bold">15</p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
