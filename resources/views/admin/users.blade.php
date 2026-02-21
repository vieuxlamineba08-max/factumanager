@extends('layouts.app')

@section('title', 'Admin - Utilisateurs')
@section('breadcrumb', 'Administration / Utilisateurs')

@section('content')

    @if(session('success'))
        <div class="alert-custom-success alert-dismissible mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-custom-error alert-dismissible mb-4">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-person-gear me-2"></i>Gestion des Utilisateurs</h5>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Clients</th>
                        <th>Produits</th>
                        <th>Factures</th>
                        <th>Inscrit le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->isAdmin())
                                    <span class="badge-status badge-payee">Admin</span>
                                @else
                                    <span class="badge-status badge-brouillon">User</span>
                                @endif
                            </td>
                            <td>{{ $user->clients_count }}</td>
                            <td>{{ $user->products_count }}</td>
                            <td>{{ $user->invoices_count }}</td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if(!$user->isAdmin())
                                    <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Supprimer">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        @endif
    </div>

@endsection