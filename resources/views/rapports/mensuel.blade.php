@extends('layouts.app')
@section('title', 'Rapport Mensuel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary"><i class="bi bi-bar-chart-line me-2"></i> Rapport Mensuel</h3>

    <div class="d-flex gap-2">
        <form action="{{ route('rapports.mensuel.pdf', [$mois, $annee]) }}" method="GET" target="_blank">
    <button class="btn btn-outline-danger shadow-sm">
        <i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF
    </button>
</form>

        <button class="btn btn-outline-secondary shadow-sm" onclick="window.print()">
            <i class="bi bi-printer-fill me-1"></i> Imprimer
        </button>
    </div>
</div>

<div class="row g-3">

    <div class="col-md-4">
        <div class="card shadow-sm border-success">
            <div class="card-body text-center">
                <i class="bi bi-currency-dollar fs-2 text-success mb-2"></i>
                <h5 class="text-success fw-bold">Recettes</h5>
                <h4>{{ number_format($recettes) }} FCFA</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-danger">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack fs-2 text-danger mb-2"></i>
                <h5 class="text-danger fw-bold">Dépenses</h5>
                <h4>{{ number_format($depenses) }} FCFA</h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-primary">
            <div class="card-body text-center">
                <i class="bi bi-graph-up fs-2 text-primary mb-2"></i>
                <h5 class="text-primary fw-bold">Bénéfice</h5>
                <h4>{{ number_format($benefice) }} FCFA</h4>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <canvas id="mensuelChart"></canvas>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('mensuelChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Recettes', 'Dépenses', 'Bénéfice'],
        datasets: [{
            label: 'Montant FCFA',
            data: @json([$recettes, $depenses, $benefice]),
            backgroundColor: ['#28a745', '#dc3545', '#0d6efd']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endsection
