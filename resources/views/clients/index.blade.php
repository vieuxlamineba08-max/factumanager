@extends('layouts.app')

@section('title', 'Clients')
@section('breadcrumb', 'Accueil / Clients')

@section('content')

    @if(session('success'))
        <div class="alert-custom-success alert-dismissible mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-people-fill me-2"></i>Liste des Clients</h5>
            <a href="{{ route('clients.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Nouveau Client
            </a>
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
                        <th>Actions</th>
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
                                <div class="d-flex gap-1">
                                    <a href="{{ route('clients.show', $client) }}" class="btn-action btn-view" title="Voir">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('clients.edit', $client) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="form-delete">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <p>Aucun client pour le moment</p>
                                    <a href="{{ route('clients.create') }}">Créer votre premier client</a>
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