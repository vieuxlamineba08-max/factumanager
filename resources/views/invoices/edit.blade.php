@extends('layouts.app')

@section('title', 'Modifier Facture')
@section('breadcrumb', 'Accueil / Factures / Modifier')

@section('content')

    <div class="form-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-pencil-fill me-2"></i>Modifier : {{ $invoice->numero }}
            </h5>
            <a href="{{ route('invoices.show', $invoice) }}" class="btn-secondary-custom">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>

        @if($errors->any())
            <div class="alert-custom-error mb-4">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                Veuillez corriger les erreurs ci-dessous.
            </div>
        @endif

        <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoiceForm">
            @csrf
            @method('PUT')

            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <label for="numero" class="form-label">N° Facture</label>
                    <input type="text" value="{{ $invoice->numero }}" class="form-control" readonly disabled>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="date_facture" class="form-label">Date Facture <span class="text-danger">*</span></label>
                    <input type="date" name="date_facture" id="date_facture"
                           value="{{ old('date_facture', $invoice->date_facture->format('Y-m-d')) }}"
                           class="form-control @error('date_facture') is-invalid @enderror" required>
                    @error('date_facture')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="date_echeance" class="form-label">Date Échéance <span class="text-danger">*</span></label>
                    <input type="date" name="date_echeance" id="date_echeance"
                           value="{{ old('date_echeance', $invoice->date_echeance->format('Y-m-d')) }}"
                           class="form-control @error('date_echeance') is-invalid @enderror" required>
                    @error('date_echeance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="statut" class="form-label">Statut <span class="text-danger">*</span></label>
                    <select name="statut" id="statut" class="form-select @error('statut') is-invalid @enderror" required>
                        <option value="brouillon" {{ old('statut', $invoice->statut) == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                        <option value="envoyée" {{ old('statut', $invoice->statut) == 'envoyée' ? 'selected' : '' }}>Envoyée</option>
                        <option value="payée" {{ old('statut', $invoice->statut) == 'payée' ? 'selected' : '' }}>Payée</option>
                        <option value="annulée" {{ old('statut', $invoice->statut) == 'annulée' ? 'selected' : '' }}>Annulée</option>
                    </select>
                    @error('statut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                    <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <input type="text" name="notes" id="notes" value="{{ old('notes', $invoice->notes) }}"
                           class="form-control" placeholder="Notes ou remarques...">
                </div>
            </div>

            {{-- Lignes de facture --}}
            <div class="table-card mb-4">
                <div class="card-header-custom">
                    <h5><i class="bi bi-list-ul me-2"></i>Lignes de facture</h5>
                    <button type="button" class="btn-primary-custom" id="addItem">
                        <i class="bi bi-plus-lg"></i> Ajouter une ligne
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0" id="itemsTable">
                        <thead>
                            <tr>
                                <th style="width:25%">Produit</th>
                                <th style="width:25%">Description</th>
                                <th style="width:10%">Qté</th>
                                <th style="width:15%">Prix Unit.</th>
                                <th style="width:8%">TVA %</th>
                                <th style="width:12%">Total HT</th>
                                <th style="width:5%"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            @foreach($invoice->items as $i => $item)
                                <tr class="item-row">
                                    <td>
                                        <select name="items[{{ $i }}][product_id]" class="form-select form-select-sm product-select">
                                            <option value="">-- Libre --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                        data-prix="{{ $product->prix_unitaire }}"
                                                        data-tva="{{ $product->tva }}"
                                                        data-description="{{ $product->nom }}"
                                                        {{ $item->product_id == $product->id ? 'selected' : '' }}>
                                                    {{ $product->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="items[{{ $i }}][description]" class="form-control form-control-sm item-description"
                                               value="{{ $item->description }}" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][quantite]" class="form-control form-control-sm item-qty"
                                               value="{{ $item->quantite }}" min="1" required>
                                    </td>
                                    <td>
                                        <input type="number" step="1" name="items[{{ $i }}][prix_unitaire]" class="form-control form-control-sm item-price"
                                               value="{{ round($item->prix_unitaire) }}" min="0" required>
                                    </td>
                                    <td>
                                        <input type="number" step="1" name="items[{{ $i }}][tva]" class="form-control form-control-sm item-tva"
                                               value="{{ round($item->tva) }}" min="0" max="100" required>
                                    </td>
                                    <td>
                                        <span class="fw-semibold item-total">{{ number_format($item->total_ht, 0, ',', ' ') }} FCFA</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-action btn-delete remove-item" title="Supprimer">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </td>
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
                            <span class="fw-semibold" id="totalHt">{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="info-label">Total TVA</span>
                            <span class="fw-semibold" id="totalTva">{{ number_format($invoice->total_tva, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold" style="font-size:16px;">Total TTC</span>
                            <span class="fw-bold" style="font-size:18px;color:#16a34a;" id="totalTtc">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('invoices.show', $invoice) }}" class="btn-secondary-custom">Annuler</a>
                <button type="submit" class="btn-primary-custom">
                    <i class="bi bi-check-lg"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>

@endsection

@section('scripts')
<script>
    const productsData = @json($products);
    let itemIndex = {{ count($invoice->items) }};

    document.getElementById('addItem').addEventListener('click', function () {
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');
        row.classList.add('item-row');

        let productOptions = '<option value="">-- Libre --</option>';
        productsData.forEach(function (p) {
            productOptions += `<option value="${p.id}" data-prix="${p.prix_unitaire}" data-tva="${p.tva}" data-description="${p.nom}">${p.nom}</option>`;
        });

        row.innerHTML = `
            <td><select name="items[${itemIndex}][product_id]" class="form-select form-select-sm product-select">${productOptions}</select></td>
            <td><input type="text" name="items[${itemIndex}][description]" class="form-control form-control-sm item-description" required></td>
            <td><input type="number" name="items[${itemIndex}][quantite]" class="form-control form-control-sm item-qty" value="1" min="1" required></td>
            <td><input type="number" step="1" name="items[${itemIndex}][prix_unitaire]" class="form-control form-control-sm item-price" value="0" min="0" required></td>
            <td><input type="number" step="1" name="items[${itemIndex}][tva]" class="form-control form-control-sm item-tva" value="20" min="0" max="100" required></td>
            <td><span class="fw-semibold item-total">0 FCFA</span></td>
            <td><button type="button" class="btn-action btn-delete remove-item"><i class="bi bi-x-lg"></i></button></td>
        `;

        tbody.appendChild(row);
        itemIndex++;
        bindEvents();
    });

    function bindEvents() {
        document.querySelectorAll('.product-select').forEach(function (select) {
            select.removeEventListener('change', onProductChange);
            select.addEventListener('change', onProductChange);
        });
        document.querySelectorAll('.item-qty, .item-price, .item-tva').forEach(function (input) {
            input.removeEventListener('input', calculateTotals);
            input.addEventListener('input', calculateTotals);
        });
        document.querySelectorAll('.remove-item').forEach(function (btn) {
            btn.removeEventListener('click', removeRow);
            btn.addEventListener('click', removeRow);
        });
    }

    function onProductChange(e) {
        const row = e.target.closest('tr');
        const selected = e.target.options[e.target.selectedIndex];
        if (selected.value) {
            row.querySelector('.item-description').value = selected.dataset.description;
            row.querySelector('.item-price').value = Math.round(selected.dataset.prix);
            row.querySelector('.item-tva').value = Math.round(selected.dataset.tva);
        }
        calculateTotals();
    }

    function removeRow(e) {
        if (document.querySelectorAll('.item-row').length > 1) {
            e.target.closest('tr').remove();
            calculateTotals();
        }
    }

    function calculateTotals() {
        let totalHt = 0, totalTva = 0;
        document.querySelectorAll('.item-row').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const tva = parseFloat(row.querySelector('.item-tva').value) || 0;
            const lineHt = qty * price;
            totalHt += lineHt;
            totalTva += lineHt * (tva / 100);
            row.querySelector('.item-total').textContent = formatPrice(lineHt) + ' FCFA';
        });
        document.getElementById('totalHt').textContent = formatPrice(totalHt) + ' FCFA';
        document.getElementById('totalTva').textContent = formatPrice(totalTva) + ' FCFA';
        document.getElementById('totalTtc').textContent = formatPrice(totalHt + totalTva) + ' FCFA';
    }

    function formatPrice(num) {
        return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
    }

    bindEvents();
    calculateTotals();
</script>
@endsection