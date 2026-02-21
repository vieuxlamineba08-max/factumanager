@extends('layouts.app')

@section('title', 'Nouveau Client')
@section('breadcrumb', 'Accueil / Clients / Nouveau')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-card">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-plus-fill me-2"></i>Nouveau Client
                    </h5>
                    <a href="{{ route('clients.index') }}" class="btn-secondary-custom">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                </div>

                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                                   class="form-control @error('nom') is-invalid @enderror" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="text" name="telephone" id="telephone" value="{{ old('telephone') }}"
                                   class="form-control @error('telephone') is-invalid @enderror"
                                   placeholder="+221 77 123 45 67">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="ville" class="form-label">Ville</label>
                            <select name="ville" id="ville" class="form-select @error('ville') is-invalid @enderror">
                                <option value="">-- Choisir --</option>
                                <option value="Dakar" {{ old('ville') == 'Dakar' ? 'selected' : '' }}>Dakar</option>
                                <option value="Thiès" {{ old('ville') == 'Thiès' ? 'selected' : '' }}>Thiès</option>
                                <option value="Saint-Louis" {{ old('ville') == 'Saint-Louis' ? 'selected' : '' }}>Saint-Louis</option>
                                <option value="Ziguinchor" {{ old('ville') == 'Ziguinchor' ? 'selected' : '' }}>Ziguinchor</option>
                                <option value="Kaolack" {{ old('ville') == 'Kaolack' ? 'selected' : '' }}>Kaolack</option>
                                <option value="Mbour" {{ old('ville') == 'Mbour' ? 'selected' : '' }}>Mbour</option>
                                <option value="Rufisque" {{ old('ville') == 'Rufisque' ? 'selected' : '' }}>Rufisque</option>
                                <option value="Touba" {{ old('ville') == 'Touba' ? 'selected' : '' }}>Touba</option>
                                <option value="Diourbel" {{ old('ville') == 'Diourbel' ? 'selected' : '' }}>Diourbel</option>
                                <option value="Tambacounda" {{ old('ville') == 'Tambacounda' ? 'selected' : '' }}>Tambacounda</option>
                                <option value="Kolda" {{ old('ville') == 'Kolda' ? 'selected' : '' }}>Kolda</option>
                                <option value="Matam" {{ old('ville') == 'Matam' ? 'selected' : '' }}>Matam</option>
                                <option value="Fatick" {{ old('ville') == 'Fatick' ? 'selected' : '' }}>Fatick</option>
                                <option value="Louga" {{ old('ville') == 'Louga' ? 'selected' : '' }}>Louga</option>
                                <option value="Kédougou" {{ old('ville') == 'Kédougou' ? 'selected' : '' }}>Kédougou</option>
                                <option value="Sédhiou" {{ old('ville') == 'Sédhiou' ? 'selected' : '' }}>Sédhiou</option>
                                <option value="Kaffrine" {{ old('ville') == 'Kaffrine' ? 'selected' : '' }}>Kaffrine</option>
                            </select>
                            @error('ville')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="adresse" class="form-label">Adresse</label>
                        <textarea name="adresse" id="adresse" rows="2"
                                  class="form-control @error('adresse') is-invalid @enderror">{{ old('adresse') }}</textarea>
                        @error('adresse')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="ninea" class="form-label">NINEA</label>
                        <input type="text" name="ninea" id="ninea" value="{{ old('ninea') }}"
                               class="form-control @error('ninea') is-invalid @enderror"
                               placeholder="Ex: 005 123 456 2G3">
                        @error('ninea')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('clients.index') }}" class="btn-secondary-custom">Annuler</a>
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection