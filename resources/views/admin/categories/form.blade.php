@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="text-sm text-slate-600">Remplissez les informations de la catégorie.</p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour à la liste</a>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ $action }}" method="POST" class="space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="grid gap-6 sm:grid-cols-2">
                    <label class="block text-sm font-medium text-slate-700">
                        Nom
                        <input type="text" name="nom" value="{{ old('nom', $categorie->nom) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none" required>
                        @error('nom')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                    <label class="block text-sm font-medium text-slate-700 sm:col-span-2">
                        Description
                        <textarea name="description" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none">{{ old('description', $categorie->description) }}</textarea>
                        @error('description')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </label>
                </div>

                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Enregistrer</button>
            </form>
        </div>
    </div>
@endsection
