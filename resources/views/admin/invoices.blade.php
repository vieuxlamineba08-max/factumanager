@extends('layouts.app')

@section('title', 'Admin - Toutes les Factures')
@section('breadcrumb', 'Administration / Factures')

@section('content')

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-receipt me-2"></i>Toutes les Factures</h5>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Utilisateur</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total HT</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td class="fw-semibold">{{ $invoice->numero }}</td>
                            <td>
                                <small class="text-muted">{{ $invoice->user->name }}</small>
                            </td>
                            <td>{{ $invoice->client->nom }}</td>
                            <td>{{ $invoice->date_facture->format('d/m/Y') }}</td>
                            <td>{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</td>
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <p>Aucune facture</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>

@endsection