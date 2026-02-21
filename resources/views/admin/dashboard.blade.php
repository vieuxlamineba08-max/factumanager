@extends('layouts.app')

@section('title', 'Admin - Dashboard')
@section('breadcrumb', 'Administration / Dashboard')

@section('content')

    {{-- Stats principales --}}
    <div class="row mb-4">
        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Utilisateurs</div>
                        <div class="stat-value">{{ $totalUsers }}</div>
                    </div>
                    <div class="stat-icon" style="background:#dbeafe;color:#2563eb;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Clients</div>
                        <div class="stat-value">{{ $totalClients }}</div>
                    </div>
                    <div class="stat-icon" style="background:#fef3c7;color:#d97706;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Produits</div>
                        <div class="stat-value">{{ $totalProducts }}</div>
                    </div>
                    <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Factures</div>
                        <div class="stat-value">{{ $totalInvoices }}</div>
                    </div>
                    <div class="stat-icon" style="background:#ede9fe;color:#7c3aed;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">CA Total</div>
                        <div class="stat-value" style="font-size:20px;">
                            {{ number_format($totalCA, 0, ',', ' ') }}
                            <small style="font-size:11px;color:#64748b;">FCFA</small>
                        </div>
                    </div>
                    <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Impayé</div>
                        <div class="stat-value" style="font-size:20px;">
                            {{ number_format($totalImpaye, 0, ',', ' ') }}
                            <small style="font-size:11px;color:#64748b;">FCFA</small>
                        </div>
                    </div>
                    <div class="stat-icon" style="background:#fee2e2;color:#dc2626;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats factures par statut --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="stat-card" style="border-left:4px solid #16a34a;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Factures Payées</div>
                        <div class="stat-value" style="color:#16a34a;">{{ $invoicesPayees }}</div>
                    </div>
                    <i class="bi bi-check-circle-fill" style="font-size:30px;color:#16a34a;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card" style="border-left:4px solid #d97706;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">En Attente</div>
                        <div class="stat-value" style="color:#d97706;">{{ $invoicesEnAttente }}</div>
                    </div>
                    <i class="bi bi-clock-fill" style="font-size:30px;color:#d97706;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card" style="border-left:4px solid #dc2626;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Annulées</div>
                        <div class="stat-value" style="color:#dc2626;">{{ $invoicesAnnulees }}</div>
                    </div>
                    <i class="bi bi-x-circle-fill" style="font-size:30px;color:#dc2626;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Dernières factures --}}
        <div class="col-md-8 mb-4">
            <div class="table-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-clock-history me-2"></i>Dernières Factures (toutes)</h5>
                    <a href="{{ route('admin.invoices') }}" class="btn-primary-custom btn-sm">
                        Voir tout
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Utilisateur</th>
                                <th>Client</th>
                                <th>Total TTC</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dernieresFactures as $invoice)
                                <tr>
                                    <td class="fw-semibold">{{ $invoice->numero }}</td>
                                    <td>
                                        <small class="text-muted">{{ $invoice->user->name }}</small>
                                    </td>
                                    <td>{{ $invoice->client->nom }}</td>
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
                                            <p>Aucune facture</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Derniers utilisateurs --}}
        <div class="col-md-4 mb-4">
            <div class="table-card">
                <div class="card-header-custom">
                    <h5><i class="bi bi-person-fill me-2"></i>Utilisateurs</h5>
                    <a href="{{ route('admin.users') }}" class="btn-primary-custom btn-sm">
                        Voir tout
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Clients</th>
                                <th>Factures</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($derniersUsers as $user)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </td>
                                    <td>{{ $user->clients_count }}</td>
                                    <td>{{ $user->invoices_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Aucun utilisateur</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection