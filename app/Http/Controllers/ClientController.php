<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = auth()->user()->clients()->latest()->paginate(10);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse'   => 'nullable|string',
            'ville'     => 'nullable|string|max:255',
            'ice'       => 'nullable|string|max:50',
        ]);

        auth()->user()->clients()->create($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès !');
    }

    public function show(Client $client)
    {
        $this->authorizeClient($client);
        $client->load('invoices');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $this->authorizeClient($client);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $this->authorizeClient($client);

        $validated = $request->validate([
            'nom'       => 'required|string|max:255',
            'email'     => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse'   => 'nullable|string',
            'ville'     => 'nullable|string|max:255',
            'ninea'       => 'nullable|string|max:50',
        ]);

        $client->update($validated);

        return redirect()->route('clients.index')
            ->with('success', 'Client modifié avec succès !');
    }

    public function destroy(Client $client)
    {
        $this->authorizeClient($client);
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès !');
    }

    private function authorizeClient(Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }
    }
}