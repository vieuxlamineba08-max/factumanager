@extends('layouts.app')

@section('title', 'Produits')
@section('breadcrumb', 'Accueil / Produits')

@section('content')

    @if(session('success'))
        <div class="alert-custom-success alert-dismissible mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <div class="card-header-custom">
            <h5><i class="bi bi-box-seam-fill me-2"></i>Liste des Produits</h5>
            <a href="{{ route('products.create') }}" class="btn-primary-custom">
                <i class="bi bi-plus-lg"></i> Nouveau Produit
            </a>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix Unitaire</th>
                        <th>Unité</th>
                        <th>TVA</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $product->nom }}</td>
                            <td>{{ Str::limit($product->description, 40) ?? '-' }}</td>
                            <td class="fw-semibold">{{ number_format($product->prix_unitaire, 2) }} DH</td>
                            <td>{{ $product->unite }}</td>
                            <td>{{ $product->tva }}%</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('products.show', $product) }}" class="btn-action btn-view" title="Voir">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn-action btn-edit" title="Modifier">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="form-delete">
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
                                    <i class="bi bi-box-seam"></i>
                                    <p>Aucun produit pour le moment</p>
                                    <a href="{{ route('products.create') }}">Créer votre premier produit</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>

@endsection