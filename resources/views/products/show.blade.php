@extends('layouts.app')

@section('title', 'Détails Produit')
@section('breadcrumb', 'Accueil / Produits / Détails')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-box-seam-fill me-2"></i>{{ $product->nom }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn-primary-custom">
                <i class="bi bi-pencil-fill"></i> Modifier
            </a>
            <a href="{{ route('products.index') }}" class="btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="info-card">
                <div class="row">
                    <div class="col-6 mb-4">
                        <div class="info-label">Nom</div>
                        <div class="info-value">{{ $product->nom }}</div>
                    </div>
                    <div class="col-6 mb-4">
                        <div class="info-label">Prix Unitaire</div>
                        <div class="info-value">{{ number_format($product->prix_unitaire, 2) }} FCFA</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">Unité</div>
                        <div class="info-value">{{ $product->unite }}</div>
                    </div>
                    <div class="col-6">
                        <div class="info-label">TVA</div>
                        <div class="info-value">{{ $product->tva }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="info-card">
                <div class="mb-4">
                    <div class="info-label">Description</div>
                    <div class="info-value">{{ $product->description ?? 'Aucune description' }}</div>
                </div>
                <div class="mb-4">
                    <div class="info-label">Prix TTC</div>
                    <div class="info-value" style="font-size:24px;color:#16a34a;">
                        {{ number_format($product->prix_unitaire * (1 + $product->tva / 100), 2) }} FCFA
                    </div>
                </div>
                <div>
                    <div class="info-label">Créé le</div>
                    <div class="info-value">{{ $product->created_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

@endsection