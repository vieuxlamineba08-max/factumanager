@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Accueil / Dashboard')

@section('content')

    {{-- Stat Cards --}}
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Clients</div>
                        <div class="stat-value">{{ auth()->user()->clients->count() }}</div>
                    </div>
                    <div class="stat-icon" style="background:#dbeafe;color:#2563eb;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Produits</div>
                        <div class="stat-value">{{ auth()->user()->products->count() }}</div>
                    </div>
                    <div class="stat-icon" style="background:#fef3c7;color:#d97706;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Factures</div>
                        <div class="stat-value">{{ auth()->user()->invoices->count() }}</div>
                    </div>
                    <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Chiffre d'affaires</div>
                        <div class="stat-value">
                            {{ number_format(auth()->user()->invoices->where('statut', 'payée')->sum('total_ttc'), 0, ',', ' ') }}
                            <small style="font-size:14px;color:#64748b;">FCFA</small>
                        </div>
                    </div>
                    <div class="stat-icon" style="background:#ede9fe;color:#7c3aed;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Dernières Factures --}}
    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-clock-history me-2"></i>Dernières Factures</h5>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(auth()->user()->invoices()->with('client')->latest()->take(5)->get() as $invoice)
                        <tr>
                            <td class="fw-semibold">{{ $invoice->numero }}</td>
                            <td>{{ $invoice->client->nom }}</td>
                            <td>{{ $invoice->date_facture->format('d/m/Y') }}</td>
                            <td class="fw-semibold">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</td>
                            <td>
                                @php
                                    $badgeClass = match($invoice->statut) {
                                        'payée' => 'badge-payee',
                                        'envoyée' => 'badge-envoyee',
                                        'annulée' => 'badge-annulee',
                                        default => 'badge-brouillon',
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">
                                    {{ ucfirst($invoice->statut) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <p>Aucune facture pour le moment</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection