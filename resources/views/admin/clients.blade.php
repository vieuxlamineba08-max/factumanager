@extends('layouts.app')

@section('title', 'Admin - Tous les Clients')
@section('breadcrumb', 'Administration / Clients')

@section('content')

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-people-fill me-2"></i>Tous les Clients</h5>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>NINEA</th>
                        <th>Créé par</th>
                        <th>Factures</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $client->nom }}</td>
                            <td>{{ $client->email ?? '-' }}</td>
                            <td>{{ $client->telephone ?? '-' }}</td>
                            <td>{{ $client->ville ?? '-' }}</td>
                            <td>{{ $client->ninea ?? '-' }}</td>
                            <td>
                                <small class="text-muted">{{ $client->user->name }}</small>
                            </td>
                            <td>{{ $client->invoices_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <p>Aucun client</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $clients->links() }}
            </div>
        @endif
    </div>

@endsection