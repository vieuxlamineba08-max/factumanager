@extends('layouts.app')

@section('title', 'Facture ' . $invoice->numero)
@section('breadcrumb', 'Accueil / Factures / Détails')

@section('content')

    @if(session('success'))
        <div class="alert-custom-success alert-dismissible mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-receipt me-2"></i>Facture {{ $invoice->numero }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn-primary-custom">
                <i class="bi bi-pencil-fill"></i> Modifier
            </a>
            <a href="{{ route('invoices.index') }}" class="btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    {{-- Infos facture --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="info-card">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informations Facture</h6>
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="info-label">N° Facture</div>
                        <div class="info-value">{{ $invoice->numero }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">Statut</div>
                        <div>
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
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">Date Facture</div>
                        <div class="info-value">{{ $invoice->date_facture->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">Date Échéance</div>
                        <div class="info-value">{{ $invoice->date_echeance->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="info-card">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-fill me-2"></i>Client</h6>
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="info-label">Nom</div>
                        <div class="info-value">{{ $invoice->client->nom }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $invoice->client->email ?? '-' }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">Téléphone</div>
                        <div class="info-value">{{ $invoice->client->telephone ?? '-' }}</div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="info-label">ICE</div>
                        <div class="info-value">{{ $invoice->client->ice ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lignes de facture --}}
    <div class="table-card mb-4">
        <div class="card-header-custom">
            <h5><i class="bi bi-list-ul me-2"></i>Détails de la facture</h5>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Description</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>TVA</th>
                        <th>Total HT</th>
                        <th>Total TTC</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $item->description }}</td>
                            <td>{{ $item->quantite }}</td>
                            <td>{{ number_format($item->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $item->tva }}%</td>
                            <td>{{ number_format($item->total_ht, 0, ',', ' ') }} FCFA</td>
                            <td class="fw-semibold">{{ number_format($item->total_ttc, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Totaux --}}
    <div class="row justify-content-end mb-4">
        <div class="col-md-4">
            <div class="info-card">
                <div class="d-flex justify-content-between mb-2">
                    <span class="info-label">Total HT</span>
                    <span class="fw-semibold">{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="info-label">Total TVA</span>
                    <span class="fw-semibold">{{ number_format($invoice->total_tva, 0, ',', ' ') }} FCFA</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold" style="font-size:16px;">Total TTC</span>
                    <span class="fw-bold" style="font-size:20px;color:#16a34a;">
                        {{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    @if($invoice->notes)
        <div class="info-card">
            <h6 class="fw-bold mb-2"><i class="bi bi-chat-text me-2"></i>Notes</h6>
            <p class="mb-0">{{ $invoice->notes }}</p>
        </div>
    @endif

@endsection