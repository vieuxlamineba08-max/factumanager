# 📋 PLAN D'IMPLÉMENTATION DÉTAILLÉ - FACTUMANAGER

**Document de planification technique**  
**Date**: 21 février 2026  
**Statut**: 📊 En cours (Phase 2)  

---

## 📊 État d'avancement global

```
Phase 1: Foundation        ████████████████████ 100% ✅ COMPLÉT
Phase 2: CRUD & Frontend  ████░░░░░░░░░░░░░░░░  20% 🔄 EN COURS
Phase 3: Features avancées ░░░░░░░░░░░░░░░░░░░░   0% ⏳ PLANIFIÉ
Phase 4: Admin Panel       ░░░░░░░░░░░░░░░░░░░░   0% ⏳ PLANIFIÉ
Phase 5: Finition & Deploy ░░░░░░░░░░░░░░░░░░░░   0% ⏳ PLANIFIÉ

Progression totale: ████░░░░░░░░░░░░░░░░ 20%
```

---

## 🎯 PHASE 2: MODULES CRUD ET FRONTEND (Semaines 3-4)

### 2.1 MODULE CLIENTS

#### 2.1.1 Routes

**Fichier**: `routes/web.php`

```php
Route::middleware(['auth'])->group(function() {
    // Clients Resource Routes
    Route::resource('clients', ClientController::class);
    // Routes additionnelles
    Route::get('clients/{client}/invoices', [ClientController::class, 'invoices'])->name('clients.invoices');
});
```

**Routes générées**:
```
GET    /clients                 → clients.index    (Lister)
POST   /clients                 → clients.store    (Créer)
GET    /clients/create          → clients.create   (Formulaire créer)
GET    /clients/{id}            → clients.show     (Afficher)
PUT    /clients/{id}            → clients.update   (Mettre à jour)
GET    /clients/{id}/edit       → clients.edit     (Formulaire éditer)
DELETE /clients/{id}            → clients.destroy  (Supprimer)
GET    /clients/{id}/invoices   → clients.invoices (Factures du client)
```

#### 2.1.2 Contrôleur

**Fichier**: `app/Http/Controllers/ClientController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClientController extends Controller
{
    public function index(): View
    {
        // Récupérer les clients de l'utilisateur connecté
        $clients = auth()->user()->clients()
            ->withCount('invoices')
            ->latest()
            ->paginate(25);
        
        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $client = auth()->user()->clients()->create($request->validated());
        
        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client créé avec succès');
    }

    public function show(Client $client): View
    {
        // Vérifier que c'est le client de l'utilisateur
        $this->authorize('view', $client);
        
        $invoices = $client->invoices()
            ->latest()
            ->take(10)
            ->get();
        
        return view('clients.show', compact('client', 'invoices'));
    }

    public function edit(Client $client): View
    {
        $this->authorize('update', $client);
        return view('clients.edit', compact('client'));
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $this->authorize('update', $client);
        
        $client->update($request->validated());
        
        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Client mis à jour avec succès');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorize('delete', $client);
        
        // Vérifier s'il y a des factures
        if ($client->invoices()->exists()) {
            // Créer un backup ou archiver
            $client->update(['deleted_at' => now()]);
            return redirect()->route('clients.index')
                ->with('warning', 'Client archivé (anciens invoices conservés)');
        }
        
        $client->delete();
        
        return redirect()
            ->route('clients.index')
            ->with('success', 'Client supprimé');
    }

    public function invoices(Client $client): View
    {
        $this->authorize('view', $client);
        
        $invoices = $client->invoices()
            ->latest()
            ->paginate(25);
        
        return view('clients.invoices', compact('client', 'invoices'));
    }
}
```

#### 2.1.3 Form Requests (Validation)

**Fichier**: `app/Http/Requests/StoreClientRequest.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['nullable', 'email', 'unique:clients,email,NULL,id,user_id,' . auth()->id()],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string', 'max:500'],
            'ville' => ['nullable', 'string', 'max:100'],
            'ninea' => ['nullable', 'string', 'max:50', 'unique:clients,ninea,NULL,id,user_id,' . auth()->id()],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du client est obligatoire',
            'nom.min' => 'Le nom doit contenir au moins 2 caractères',
            'email.unique' => 'Cet email est déjà utilisé par un autre client',
            'ninea.unique' => 'Ce NINEA existe déjà',
        ];
    }
}
```

**Fichier**: `app/Http/Requests/UpdateClientRequest.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && $this->client->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['nullable', 'email', 'unique:clients,email,' . $this->client->id . ',id'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'adresse' => ['nullable', 'string', 'max:500'],
            'ville' => ['nullable', 'string', 'max:100'],
            'ninea' => ['nullable', 'string', 'max:50', 'unique:clients,ninea,' . $this->client->id . ',id'],
        ];
    }
}
```

#### 2.1.4 Vue Liste (index)

**Fichier**: `resources/views/clients/index.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1b1b18] dark:text-white">Mes clients</h1>
        <a href="{{ route('clients.create') }}" class="px-6 py-2 bg-[#f53003] text-white rounded-sm font-semibold hover:opacity-90 transition">
            + Ajouter un client
        </a>
    </div>

    @if ($message = session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ $message }}
        </div>
    @endif

    @if ($clients->count() > 0)
        <div class="overflow-x-auto bg-white dark:bg-[#1a1a17] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <table class="w-full">
                <thead class="bg-[#f5f5f5] dark:bg-[#2a2a27] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#1b1b18] dark:text-white">Nom</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#1b1b18] dark:text-white">Email</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#1b1b18] dark:text-white">Téléphone</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#1b1b18] dark:text-white">Factures</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#1b1b18] dark:text-white">Ajouté</th>
                        <th class="px-6 py-3 text-right text-sm font-semibold text-[#1b1b18] dark:text-white">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a27] transition">
                            <td class="px-6 py-4 text-sm font-medium text-[#1b1b18] dark:text-white">
                                <a href="{{ route('clients.show', $client) }}" class="text-[#f53003] hover:underline">
                                    {{ $client->nom }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $client->email ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">{{ $client->telephone ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                    {{ $client->invoices_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
                                {{ $client->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-semibold">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:text-blue-800">Modifier</a>
                                    <a href="{{ route('clients.invoices', $client) }}" class="text-green-600 hover:text-green-800">Factures</a>
                                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Êtes-vous sûr?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $clients->links() }}
        </div>
    @else
        <div class="p-8 text-center bg-[#f5f5f5] dark:bg-[#2a2a27] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <p class="text-[#706f6c] dark:text-[#A1A09A] mb-4">Aucun client pour le moment</p>
            <a href="{{ route('clients.create') }}" class="text-[#f53003] font-semibold hover:underline">
                Créer votre premier client
            </a>
        </div>
    @endif
</div>
@endsection
```

#### 2.1.5 Vue Créer/Éditer

**Fichier**: `resources/views/clients/create.blade.php` & `resources/views/clients/edit.blade.php`

```blade
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold text-[#1b1b18] dark:text-white mb-6">
        {{ isset($client) ? 'Modifier le client' : 'Ajouter un client' }}
    </h1>

    <form action="{{ isset($client) ? route('clients.update', $client) : route('clients.store') }}" 
          method="POST" 
          class="bg-white dark:bg-[#1a1a17] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] p-6">
        @csrf
        @isset($client)
            @method('PUT')
        @endisset

        <!-- Nom -->
        <div class="mb-6">
            <label for="nom" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                Nom du client <span class="text-red-600">*</span>
            </label>
            <input type="text" 
                   id="nom" 
                   name="nom" 
                   value="{{ old('nom', $client->nom ?? '') }}"
                   required
                   placeholder="Entreprise ABC ou Jean Dupont"
                   class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">
            @error('nom')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                Email
            </label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $client->email ?? '') }}"
                   placeholder="contact@cliente.com"
                   class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">
            @error('email')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Téléphone -->
        <div class="mb-6">
            <label for="telephone" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                Téléphone
            </label>
            <input type="tel" 
                   id="telephone" 
                   name="telephone" 
                   value="{{ old('telephone', $client->telephone ?? '') }}"
                   placeholder="+221 77 123 45 67"
                   class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">
            @error('telephone')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Adresse -->
        <div class="mb-6">
            <label for="adresse" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                Adresse
            </label>
            <textarea id="adresse" 
                      name="adresse" 
                      rows="2"
                      placeholder="Rue, numéro, quartier..."
                      class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">{{ old('adresse', $client->adresse ?? '') }}</textarea>
            @error('adresse')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Ville -->
        <div class="mb-6">
            <label for="ville" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                Ville
            </label>
            <input type="text" 
                   id="ville" 
                   name="ville" 
                   value="{{ old('ville', $client->ville ?? '') }}"
                   placeholder="Dakar"
                   class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">
            @error('ville')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- NINEA -->
        <div class="mb-6">
            <label for="ninea" class="block text-sm font-semibold text-[#1b1b18] dark:text-white mb-2">
                NINEA (Numéro d'identification)
            </label>
            <input type="text" 
                   id="ninea" 
                   name="ninea" 
                   value="{{ old('ninea', $client->ninea ?? '') }}"
                   placeholder="12345678"
                   class="w-full px-4 py-2 border border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm bg-white dark:bg-[#2a2a27] text-[#1b1b18] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#f53003]">
            @error('ninea')
                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-4">
            <button type="submit" 
                    class="flex-1 px-6 py-3 bg-[#f53003] text-white rounded-sm font-semibold hover:opacity-90 transition">
                {{ isset($client) ? 'Mettre à jour' : 'Créer le client' }}
            </button>
            <a href="{{ route('clients.index') }}" 
               class="flex-1 px-6 py-3 border-2 border-[#1b1b18] dark:border-white text-[#1b1b18] dark:text-white rounded-sm font-semibold hover:bg-[#f5f5f5] dark:hover:bg-gray-900 transition text-center">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
```

#### 2.1.6 Policy (Autorisation)

**Fichier**: `app/Policies/ClientPolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Client;

class ClientPolicy
{
    public function view(User $user, Client $client): bool
    {
        return $user->id === $client->user_id;
    }

    public function update(User $user, Client $client): bool
    {
        return $user->id === $client->user_id;
    }

    public function delete(User $user, Client $client): bool
    {
        return $user->id === $client->user_id;
    }
}
```

---

### 2.2 MODULE PRODUITS

#### 2.2.1 Routes

```php
Route::middleware(['auth'])->group(function() {
    Route::resource('products', ProductController::class);
});
```

#### 2.2.2 Contrôleur

**Fichier**: `app/Http/Controllers/ProductController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = auth()->user()->products()
            ->withCount('invoiceItems')
            ->latest()
            ->paginate(25);
        
        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = auth()->user()->products()->create($request->validated());
        
        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Produit créé avec succès');
    }

    public function show(Product $product): View
    {
        $this->authorize('view', $product);
        
        $usageCount = $product->invoiceItems()->distinct('invoice_id')->count();
        
        return view('products.show', compact('product', 'usageCount'));
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        
        $product->update($request->validated());
        
        return redirect()
            ->route('products.show', $product)
            ->with('success', 'Produit mis à jour');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        
        $product->delete();
        
        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprimé');
    }
}
```

#### 2.2.3 Validation

```php
// StoreProductRequest
public function rules(): array
{
    return [
        'nom' => ['required', 'string', 'min:2', 'max:255', 'unique:products,nom,NULL,id,user_id,' . auth()->id()],
        'description' => ['nullable', 'string', 'max:1000'],
        'prix_unitaire' => ['required', 'numeric', 'min:0.01'],
        'unite' => ['nullable', 'string', 'max:50'],
        'tva' => ['required', 'numeric', 'min:0', 'max:100'],
    ];
}
```

---

### 2.3 MODULE FACTURES (PRIORITÉ HAUTE)

#### 2.3.1 Routes

```php
Route::middleware(['auth'])->group(function() {
    Route::resource('invoices', InvoiceController::class);
    
    // Routes supplémentaires
    Route::patch('invoices/{invoice}/send', [InvoiceController::class, 'send'])->name('invoices.send');
    Route::patch('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
    Route::patch('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
});
```

#### 2.3.2 Contrôleur

**Fichier**: `app/Http/Controllers/InvoiceController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use App\Services\InvoiceService;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceService $service) {}

    public function index(): View
    {
        $invoices = auth()->user()->invoices()
            ->with('client')
            ->latest()
            ->paginate(25);
        
        $statuts = ['brouillon', 'envoyée', 'payée', 'annulée'];
        
        return view('invoices.index', compact('invoices', 'statuts'));
    }

    public function create(): View
    {
        $clients = auth()->user()->clients()->orderBy('nom')->get();
        $products = auth()->user()->products()->get();
        
        return view('invoices.create', compact('clients', 'products'));
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = $this->service->createInvoice($request->validated());
        
        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Facture créée avec succès');
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);
        
        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $this->authorize('update', $invoice);
        
        if ($invoice->statut !== 'brouillon') {
            return back()->with('warning', 'Seules les brouillons peuvent être modifiés');
        }
        
        $clients = auth()->user()->clients()->get();
        $products = auth()->user()->products()->get();
        
        return view('invoices.edit', compact('invoice', 'clients', 'products'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $this->authorize('update', $invoice);
        
        if ($invoice->statut !== 'brouillon') {
            return back()->with('error', 'Impossible de modifier une facture validée');
        }
        
        $invoice = $this->service->updateInvoice($invoice, $request->validated());
        
        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Facture mise à jour');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->authorize('delete', $invoice);
        
        if ($invoice->statut !== 'brouillon') {
            return back()->with('error', 'Seules les brouillons peuvent être supprimées');
        }
        
        $invoice->delete();
        
        return redirect()
            ->route('invoices.index')
            ->with('success', 'Facture supprimée');
    }

    public function send(Invoice $invoice): RedirectResponse
    {
        $this->authorize('update', $invoice);
        
        if ($invoice->statut !== 'brouillon') {
            return back()->with('error', 'Statut invalide');
        }
        
        $invoice->update(['statut' => 'envoyée']);
        
        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Facture marquée comme envoyée');
    }

    public function markPaid(Invoice $invoice): RedirectResponse
    {
        $this->authorize('update', $invoice);
        
        if ($invoice->statut !== 'envoyée') {
            return back()->with('error', 'Seules les factures envoyées peuvent être marquées comme payées');
        }
        
        $invoice->update(['statut' => 'payée']);
        
        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Facture marquée comme payée');
    }

    public function cancel(Invoice $invoice): RedirectResponse
    {
        $this->authorize('update', $invoice);
        
        $invoice->update(['statut' => 'annulée']);
        
        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Facture annulée');
    }

    public function pdf(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);
        
        return $this->service->generatePdf($invoice);
    }
}
```

#### 2.3.3 Service (Logique métier)

**Fichier**: `app/Services/InvoiceService.php`

```php
<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Eloquent\Collection;

class InvoiceService
{
    public function createInvoice(array $data): Invoice
    {
        $invoice = Invoice::create([
            'user_id' => auth()->id(),
            'client_id' => $data['client_id'],
            'numero' => $this->generateNumber(),
            'date_facture' => $data['date_facture'] ?? today(),
            'date_echeance' => $data['date_echeance'] ?? today()->addDays(30),
            'statut' => 'brouillon',
            'notes' => $data['notes'] ?? null,
        ]);

        $this->addItems($invoice, $data['items']);
        $this->calculateTotals($invoice);

        return $invoice;
    }

    public function updateInvoice(Invoice $invoice, array $data): Invoice
    {
        $invoice->update([
            'client_id' => $data['client_id'],
            'date_facture' => $data['date_facture'],
            'date_echeance' => $data['date_echeance'],
            'notes' => $data['notes'] ?? null,
        ]);

        // Supprimer anciens items
        $invoice->items()->delete();

        // Ajouter nouveaux items
        $this->addItems($invoice, $data['items']);
        $this->calculateTotals($invoice);

        return $invoice;
    }

    private function addItems(Invoice $invoice, array $items): void
    {
        foreach ($items as $item) {
            $quantite = $item['quantite'];
            $prix = $item['prix_unitaire'];
            $tva = $item['tva'] ?? 20;

            $total_ht = $quantite * $prix;
            $total_ttc = $total_ht * (1 + $tva / 100);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'] ?? null,
                'description' => $item['description'],
                'quantite' => $quantite,
                'prix_unitaire' => $prix,
                'tva' => $tva,
                'total_ht' => $total_ht,
                'total_ttc' => $total_ttc,
            ]);
        }
    }

    private function calculateTotals(Invoice $invoice): void
    {
        $items = $invoice->items()->get();

        $total_ht = $items->sum('total_ht');
        $total_tva = $items->sum(fn($item) => $item->total_ht * ($item->tva / 100));
        $total_ttc = $total_ht + $total_tva;

        $invoice->update([
            'total_ht' => $total_ht,
            'total_tva' => $total_tva,
            'total_ttc' => $total_ttc,
        ]);
    }

    private function generateNumber(): string
    {
        $year = date('Y');
        $lastInvoice = Invoice::where('user_id', auth()->id())
            ->whereYear('created_at', $year)
            ->latest('id')
            ->first();

        $number = ($lastInvoice ? intval(substr($lastInvoice->numero, -3)) : 0) + 1;

        return sprintf('FAC-%s-%03d', $year, $number);
    }

    public function generatePdf(Invoice $invoice): Response
    {
        // À implémenter avec DomPDF
        // return PDF::loadView('invoices.pdf', ['invoice' => $invoice])
        //     ->download('FAC-' . $invoice->numero . '.pdf');
    }
}
```

---

## 🎨 VUE INDEX FACTURES

```blade
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#1b1b18] dark:text-white">Mes factures</h1>
        <a href="{{ route('invoices.create') }}" class="px-6 py-2 bg-[#f53003] text-white rounded-sm font-semibold hover:opacity-90 transition">
            + Créer une facture
        </a>
    </div>

    <!-- Filtres -->
    <div class="mb-6 flex gap-2 flex-wrap">
        @foreach ($statuts as $statut)
            <button class="px-4 py-2 border-2 border-[#e3e3e0] dark:border-[#3E3E3A] rounded-sm text-sm font-semibold text-[#1b1b18] dark:text-white hover:border-[#f53003]">
                {{ ucfirst($statut) }}
            </button>
        @endforeach
    </div>

    <!-- Tableau -->
    <div class="overflow-x-auto bg-white dark:bg-[#1a1a17] rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A]">
        <table class="w-full">
            <thead class="bg-[#f5f5f5] dark:bg-[#2a2a27] border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Numéro</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Client</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold">Statut</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Montant TTC</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoices as $invoice)
                    <tr class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#f5f5f5] dark:hover:bg-[#2a2a27]">
                        <td class="px-6 py-4">
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-[#f53003] hover:underline font-semibold">
                                {{ $invoice->numero }}
                            </a>
                        </td>
                        <td class="px-6 py-4">{{ $invoice->client->nom }}</td>
                        <td class="px-6 py-4 text-sm text-[#706f6c]">{{ $invoice->date_facture->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($invoice->statut === 'brouillon') bg-gray-100 text-gray-800
                                @elseif($invoice->statut === 'envoyée') bg-blue-100 text-blue-800
                                @elseif($invoice->statut === 'payée') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($invoice->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-semibold">{{ number_format($invoice->total_ttc, 2, '.', ' ') }} FCFA</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('invoices.show', $invoice) }}" class="text-blue-600 text-sm hover:underline">Voir</a>
                                <a href="{{ route('invoices.pdf', $invoice) }}" class="text-green-600 text-sm hover:underline">PDF</a>
                                <a href="{{ route('invoices.edit', $invoice) }}" class="text-yellow-600 text-sm hover:underline">Éditer</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $invoices->links() }}
    </div>
</div>
@endsection
```

---

## ⏱️ TIMELINE ESTIMÉ

```
Semaine 3 (Jours 1-5):
├─ Jour 1-2: Module Clients (CRUD + Views)
├─ Jour 3: Module Produits (CRUD + Views)
└─ Jour 4-5: Routes & Polices

Semaine 4 (Jours 6-10):
├─ Jour 6-8: Module Factures (Complex)
│  ├─ Routes & Contrôleur
│  ├─ Service de calcul
│  └─ Views (create/edit/show)
├─ Jour 9: Validation & Permissions
└─ Jour 10: Testing basic CRUD

```

---

## ✅ CHECKLIST PHASE 2

```
CLIENTS:
  ☐ Routes resource
  ☐ ClientController (CRUD)
  ☐ Form Requests (Store/Update)
  ☐ ClientPolicy
  ☐ View index
  ☐ View create/edit
  ☐ View show
  ☐ Tests

PRODUITS:
  ☐ Routes resource
  ☐ ProductController (CRUD)
  ☐ Form Requests
  ☐ ProductPolicy
  ☐ Views (index, create, edit, show)
  ☐ Tests

FACTURES:
  ☐ Routes (resource + actions)
  ☐ InvoiceController
  ☐ InvoiceService
  ☐ Form Request
  ☐ InvoicePolicy
  ☐ View create (multiétape)
  ☐ View edit
  ☐ View show (détail)
  ☐ View index
  ☐ Actions (send, mark-paid, cancel)
  ☐ Tests
```

---

**Document continué dans les phases suivantes...**

Document préparé le 21 février 2026

