<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = auth()->user()->products()->latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'           => 'required|string|max:255',
            'description'   => 'nullable|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'unite'         => 'required|string|max:50',
            'tva'           => 'required|numeric|min:0|max:100',
        ]);

        auth()->user()->products()->create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit créé avec succès !');
    }

    public function show(Product $product)
    {
        $this->authorizeProduct($product);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeProduct($product);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $validated = $request->validate([
            'nom'           => 'required|string|max:255',
            'description'   => 'nullable|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'unite'         => 'required|string|max:50',
            'tva'           => 'required|numeric|min:0|max:100',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produit modifié avec succès !');
    }

    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès !');
    }

    private function authorizeProduct(Product $product)
    {
        if ($product->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
    }
}