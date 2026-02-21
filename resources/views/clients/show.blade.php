@extends('layouts.app')

@section('title', 'Détails Client')
@section('breadcrumb', 'Accueil / Clients / Détails')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-person-fill me-2"></i>{{ $client->nom }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('clients.edit', $client) }}" class="btn-primary-custom">
                <i class="bi bi-pencil-fill"></i> Modifier
            </a>
            <a href="{{ route('clients.index') }}" class="btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="info-card">
                <div class="row">
                    <div class="col-6 mb-4">
                        <div class="info-label">Nom</div>
                        <div class="info-value">{{ $client->nom }}</div>
                    </div>
                    <div class="col-6 mb-4">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $client->email ?? '-' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{ $client->telephone ?? '-' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">Ville</div>
                        <div class="info-value">{{ $client->ville ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="info-card">
                <div class="mb-4">
                    <div class="info-label">Adresse</div>
                    <div class="info-value">{{ $client->adresse ?? '-' }}</div>
                </div>
                <div class="mb-4">
                    <div class="info-label">NINEA</div>
                    <div class="info-value">{{ $client->ninea ?? '-' }}</div>
                </div>
                <div>
                    <div class="info-label">Nombre de factures</div>
                    <div class="info-value">{{ $client->invoices->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-receipt me-2"></i>Factures de ce client</h5>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Date</th>
                        <th>Échéance</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($client->invoices as $invoice)
                        <tr>
                            <td class="fw-semibold">{{ $invoice->numero }}</td>
                            <td>{{ $invoice->date_facture->format('d/m/Y') }}</td>
                            <td>{{ $invoice->date_echeance->format('d/m/Y') }}</td>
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
                                    <i class="bi bi-receipt"></i>
                                    <p>Aucune facture pour ce client</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection