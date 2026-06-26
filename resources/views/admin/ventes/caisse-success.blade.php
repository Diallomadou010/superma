@extends('admin.layout')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Vente créée avec succès</h1>
            <p class="mt-3 text-sm text-slate-600">La vente a été enregistrée et le ticket est prêt.</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Vente #</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $vente->id }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Total</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ number_format($vente->total, 2, ',', ' ') }} €</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row">
                <a href="{{ $ticket_url }}" target="_blank" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Télécharger le ticket</a>
                <a href="{{ route('admin.ventes.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-slate-50">Retour aux ventes</a>
            </div>
        </div>
    </div>

    @if ($auto_download)
        <script>
            window.addEventListener('load', function () {
                window.location.href = "{{ $ticket_url }}";
            });
        </script>
    @endif
@endsection
