<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}

                    @auth
                        <div class="mt-4 flex flex-wrap items-center gap-4">
                            <a href="{{ route('admin.dashboard') }}" class="rounded-md bg-slate-100 px-3 py-2 text-sm text-slate-700 hover:bg-slate-200">Administration</a>
                            <a href="{{ route('admin.lignes-ventes.index') }}" class="rounded-md bg-slate-100 px-3 py-2 text-sm text-slate-700 hover:bg-slate-200">Lignes de vente</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
