@extends('layouts.app')

@section('title', 'Factures')
@section('breadcrumb', 'Accueil / Factures')

@section('content')

    @if(session('success'))
        <div class="alert-custom-success alert-dismissible mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-receipt me-2"></i>Liste des Factures</h5>
            <a href="{{ route('invoices.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Nouvelle Facture
            </a>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>N° Facture</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Échéance</th>
                        <th>Total HT</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td class="fw-semibold">{{ $invoice->numero }}</td>
                            <td>{{ $invoice->client->nom }}</td>
                            <td>{{ $invoice->date_facture->format('d/m/Y') }}</td>
                            <td>{{ $invoice->date_echeance->format('d/m/Y') }}</td>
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
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn-action btn-view" title="Voir">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <p>Aucune facture pour le moment</p>
                                    <a href="{{ route('invoices.create') }}">Créer votre première facture</a>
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