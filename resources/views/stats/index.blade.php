@extends('layouts.app')
@section('title', 'Statistiques')
@section('breadcrumb')
    <li class="breadcrumb-item active">Statistiques</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Tableau de bord</h4>
        <small class="text-muted">Vue d'ensemble du {{ \Carbon\Carbon::parse($debut)->format('d/m/Y') }}
            au {{ \Carbon\Carbon::parse($fin)->format('d/m/Y') }}</small>
    </div>
    <form class="d-flex gap-2 align-items-end" method="GET" action="{{ route('commandes.statistiques') }}">
        <div>
            <label class="form-label mb-1" style="font-size:.75rem;font-weight:600">Du</label>
            <input type="date" name="debut" class="form-control form-control-sm" value="{{ $debut }}">
        </div>
        <div>
            <label class="form-label mb-1" style="font-size:.75rem;font-weight:600">Au</label>
            <input type="date" name="fin" class="form-control form-control-sm" value="{{ $fin }}">
        </div>
        <button class="btn btn-primary btn-sm">
            <i class="bi bi-funnel me-1"></i>Filtrer
        </button>
    </form>
</div>

{{-- ── KPI Cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#2563eb,#3b82f6)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Chiffre d'affaires</div>
                    <div class="stat-val">{{ number_format($totalVentes, 0, ',', ' ') }}</div>
                    <div style="font-size:.75rem;opacity:.8">FCFA — ventes encaissées</div>
                </div>
                <i class="bi bi-cash-stack stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#16a34a,#22c55e)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Nombre de ventes</div>
                    <div class="stat-val">{{ $nbVentes }}</div>
                    <div style="font-size:.75rem;opacity:.8">transactions effectuées</div>
                </div>
                <i class="bi bi-cart3 stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#d97706,#f59e0b)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Achats / Approvisionnements</div>
                    <div class="stat-val">{{ number_format($totalAchats, 0, ',', ' ') }}</div>
                    <div style="font-size:.75rem;opacity:.8">FCFA</div>
                </div>
                <i class="bi bi-bag-check stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#dc2626,#ef4444)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Crédits impayés</div>
                    <div class="stat-val">{{ number_format($totalCredits, 0, ',', ' ') }}</div>
                    <div style="font-size:.75rem;opacity:.8">FCFA à recouvrer</div>
                </div>
                <i class="bi bi-exclamation-circle stat-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- ── Graphiques ── --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-graph-up me-2 text-primary"></i>Évolution des ventes</span>
            </div>
            <div class="card-body">
                <canvas id="chartVentes" height="80"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2 text-success"></i>Top 10 Produits
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr>
                            <th>Produit</th>
                            <th class="text-end">Qté</th>
                            <th class="text-end">Montant</th>
                        </tr></thead>
                        <tbody>
                        @forelse($ventesParProduit as $ligne)
                            <tr>
                                <td>{{ $ligne->nom }}</td>
                                <td class="text-end">{{ $ligne->total_quantite }}</td>
                                <td class="text-end text-primary fw-semibold">
                                    {{ number_format($ligne->total_montant, 0, ',', ' ') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Aucune vente</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Stock faible ── --}}
@if($stockFaible->isNotEmpty())
<div class="card border-warning">
    <div class="card-header text-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Produits à stock faible (≤ 5 unités) — {{ $stockFaible->count() }} article(s)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr></thead>
                <tbody>
                @foreach($stockFaible as $p)
                    <tr>
                        <td>{{ $p->nom }}</td>
                        <td><span class="badge bg-secondary">{{ $p->categorie->nom ?? '—' }}</span></td>
                        <td>
                            @if($p->quantite_stock == 0)
                                <span class="badge badge-stock-out">Rupture</span>
                            @else
                                <span class="badge badge-stock-low">{{ $p->quantite_stock }} {{ $p->unite }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('commandes.create') }}?type=achat"
                               class="btn btn-xs btn-outline-success" style="font-size:.75rem;padding:.2rem .5rem">
                                <i class="bi bi-plus"></i> Approvisionner
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
const labels = @json($ventesParJour->pluck('date'));
const data   = @json($ventesParJour->pluck('total'));

new Chart(document.getElementById('chartVentes'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Ventes (FCFA)',
            data,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,.08)',
            tension: .4,
            fill: true,
            pointRadius: 4,
            pointBackgroundColor: '#2563eb',
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
