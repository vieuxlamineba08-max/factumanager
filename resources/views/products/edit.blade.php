@extends('layouts.app')

@section('title', 'Modifier Produit')
@section('breadcrumb', 'Accueil / Produits / Modifier')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-pencil-fill me-2"></i>Modifier : {{ $product->nom }}
                    </h5>
                    <a href="{{ route('products.index') }}" class="btn-secondary-custom">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>

                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom', $product->nom) }}"
                                   class="form-control @error('nom') is-invalid @enderror" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="prix_unitaire" class="form-label">Prix Unitaire (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="prix_unitaire" id="prix_unitaire" value="{{ old('prix_unitaire', $product->prix_unitaire) }}"
                                   class="form-control @error('prix_unitaire') is-invalid @enderror" required>
                            @error('prix_unitaire')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="unite" class="form-label">Unité <span class="text-danger">*</span></label>
                            <select name="unite" id="unite" class="form-select @error('unite') is-invalid @enderror" required>
                                <option value="unité" {{ old('unite', $product->unite) == 'unité' ? 'selected' : '' }}>Unité</option>
                                <option value="kg" {{ old('unite', $product->unite) == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                                <option value="litre" {{ old('unite', $product->unite) == 'litre' ? 'selected' : '' }}>Litre</option>
                                <option value="mètre" {{ old('unite', $product->unite) == 'mètre' ? 'selected' : '' }}>Mètre</option>
                                <option value="m²" {{ old('unite', $product->unite) == 'm²' ? 'selected' : '' }}>Mètre carré (m²)</option>
                                <option value="heure" {{ old('unite', $product->unite) == 'heure' ? 'selected' : '' }}>Heure</option>
                                <option value="jour" {{ old('unite', $product->unite) == 'jour' ? 'selected' : '' }}>Jour</option>
                                <option value="forfait" {{ old('unite', $product->unite) == 'forfait' ? 'selected' : '' }}>Forfait</option>
                            </select>
                            @error('unite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tva" class="form-label">TVA (%) <span class="text-danger">*</span></label>
                            <select name="tva" id="tva" class="form-select @error('tva') is-invalid @enderror" required>
                                <option value="0" {{ old('tva', $product->tva) == '0' ? 'selected' : '' }}>0%</option>
                                <option value="7" {{ old('tva', $product->tva) == '7' ? 'selected' : '' }}>7%</option>
                                <option value="10" {{ old('tva', $product->tva) == '10' ? 'selected' : '' }}>10%</option>
                                <option value="14" {{ old('tva', $product->tva) == '14' ? 'selected' : '' }}>14%</option>
                                <option value="20" {{ old('tva', $product->tva) == '20' ? 'selected' : '' }}>20%</option>
                            </select>
                            @error('tva')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('products.index') }}" class="btn-secondary-custom">Annuler</a>
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection