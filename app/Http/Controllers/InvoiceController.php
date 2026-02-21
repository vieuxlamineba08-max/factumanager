<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = auth()->user()->invoices()
            ->with('client')
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = auth()->user()->clients()->orderBy('nom')->get();
        $products = auth()->user()->products()->orderBy('nom')->get();
        $numero = $this->generateNumero();

        return view('invoices.create', compact('clients', 'products', 'numero'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'numero'        => 'required|string|unique:invoices,numero',
            'date_facture'  => 'required|date',
            'date_echeance' => 'required|date|after_or_equal:date_facture',
            'notes'         => 'nullable|string',
            'items'         => 'required|array|min:1',
            'items.*.product_id'     => 'nullable|exists:products,id',
            'items.*.description'    => 'required|string',
            'items.*.quantite'       => 'required|integer|min:1',
            'items.*.prix_unitaire'  => 'required|numeric|min:0',
            'items.*.tva'            => 'required|numeric|min:0|max:100',
        ]);

        // Vérifier que le client appartient au user
        $client = Client::findOrFail($validated['client_id']);
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        // Calculer les totaux
        $totalHt = 0;
        $totalTva = 0;

        foreach ($validated['items'] as $item) {
            $itemHt = $item['quantite'] * $item['prix_unitaire'];
            $itemTva = $itemHt * ($item['tva'] / 100);
            $totalHt += $itemHt;
            $totalTva += $itemTva;
        }

        $totalTtc = $totalHt + $totalTva;

        // Créer la facture
        $invoice = auth()->user()->invoices()->create([
            'client_id'     => $validated['client_id'],
            'numero'        => $validated['numero'],
            'date_facture'  => $validated['date_facture'],
            'date_echeance' => $validated['date_echeance'],
            'statut'        => 'brouillon',
            'total_ht'      => $totalHt,
            'total_tva'     => $totalTva,
            'total_ttc'     => $totalTtc,
            'notes'         => $validated['notes'],
        ]);

        // Créer les lignes de facture
        foreach ($validated['items'] as $item) {
            $itemHt = $item['quantite'] * $item['prix_unitaire'];
            $itemTva = $itemHt * ($item['tva'] / 100);
            $itemTtc = $itemHt + $itemTva;

            $invoice->items()->create([
                'product_id'     => $item['product_id'] ?? null,
                'description'    => $item['description'],
                'quantite'       => $item['quantite'],
                'prix_unitaire'  => $item['prix_unitaire'],
                'tva'            => $item['tva'],
                'total_ht'       => $itemHt,
                'total_ttc'      => $itemTtc,
            ]);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Facture créée avec succès !');
    }

    public function show(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->load('client', 'items.product');

        return view('invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->load('items');
        $clients = auth()->user()->clients()->orderBy('nom')->get();
        $products = auth()->user()->products()->orderBy('nom')->get();

        return view('invoices.edit', compact('invoice', 'clients', 'products'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);

        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',
            'date_facture'  => 'required|date',
            'date_echeance' => 'required|date|after_or_equal:date_facture',
            'statut'        => 'required|in:brouillon,envoyée,payée,annulée',
            'notes'         => 'nullable|string',
            'items'         => 'required|array|min:1',
            'items.*.product_id'     => 'nullable|exists:products,id',
            'items.*.description'    => 'required|string',
            'items.*.quantite'       => 'required|integer|min:1',
            'items.*.prix_unitaire'  => 'required|numeric|min:0',
            'items.*.tva'            => 'required|numeric|min:0|max:100',
        ]);

        // Vérifier que le client appartient au user
        $client = Client::findOrFail($validated['client_id']);
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        // Calculer les totaux
        $totalHt = 0;
        $totalTva = 0;

        foreach ($validated['items'] as $item) {
            $itemHt = $item['quantite'] * $item['prix_unitaire'];
            $itemTva = $itemHt * ($item['tva'] / 100);
            $totalHt += $itemHt;
            $totalTva += $itemTva;
        }

        $totalTtc = $totalHt + $totalTva;

        // Mettre à jour la facture
        $invoice->update([
            'client_id'     => $validated['client_id'],
            'date_facture'  => $validated['date_facture'],
            'date_echeance' => $validated['date_echeance'],
            'statut'        => $validated['statut'],
            'total_ht'      => $totalHt,
            'total_tva'     => $totalTva,
            'total_ttc'     => $totalTtc,
            'notes'         => $validated['notes'],
        ]);

        // Supprimer les anciennes lignes et recréer
        $invoice->items()->delete();

        foreach ($validated['items'] as $item) {
            $itemHt = $item['quantite'] * $item['prix_unitaire'];
            $itemTva = $itemHt * ($item['tva'] / 100);
            $itemTtc = $itemHt + $itemTva;

            $invoice->items()->create([
                'product_id'     => $item['product_id'] ?? null,
                'description'    => $item['description'],
                'quantite'       => $item['quantite'],
                'prix_unitaire'  => $item['prix_unitaire'],
                'tva'            => $item['tva'],
                'total_ht'       => $itemHt,
                'total_ttc'      => $itemTtc,
            ]);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Facture modifiée avec succès !');
    }

    public function destroy(Invoice $invoice)
    {
        $this->authorizeInvoice($invoice);
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Facture supprimée avec succès !');
    }

    // ========== MÉTHODES PRIVÉES ==========

    private function authorizeInvoice(Invoice $invoice)
    {
        if ($invoice->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
    }

    private function generateNumero()
    {
        $year = date('Y');
        $lastInvoice = Invoice::where('numero', 'like', "FAC-{$year}-%")
            ->orderBy('numero', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice->numero, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "FAC-{$year}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}