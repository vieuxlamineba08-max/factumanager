<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalClients = Client::count();
        $totalProducts = Product::count();
        $totalInvoices = Invoice::count();

        $totalCA = Invoice::where('statut', 'payée')->sum('total_ttc');
        $totalImpaye = Invoice::whereIn('statut', ['brouillon', 'envoyée'])->sum('total_ttc');

        $invoicesPayees = Invoice::where('statut', 'payée')->count();
        $invoicesEnAttente = Invoice::whereIn('statut', ['brouillon', 'envoyée'])->count();
        $invoicesAnnulees = Invoice::where('statut', 'annulée')->count();

        $dernieresFactures = Invoice::with('client', 'user')
            ->latest()
            ->take(10)
            ->get();

        $derniersUsers = User::where('role', 'user')
            ->withCount('invoices', 'clients')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalClients',
            'totalProducts',
            'totalInvoices',
            'totalCA',
            'totalImpaye',
            'invoicesPayees',
            'invoicesEnAttente',
            'invoicesAnnulees',
            'dernieresFactures',
            'derniersUsers'
        ));
    }

    public function users()
    {
        $users = User::withCount('invoices', 'clients', 'products')
            ->latest()
            ->paginate(10);

        return view('admin.users', compact('users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.users')
                ->with('error', 'Impossible de supprimer un admin !');
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur supprimé avec succès !');
    }

    public function allInvoices()
    {
        $invoices = Invoice::with('client', 'user')
            ->latest()
            ->paginate(15);

        return view('admin.invoices', compact('invoices'));
    }

    public function allClients()
    {
        $clients = Client::with('user')
            ->withCount('invoices')
            ->latest()
            ->paginate(15);

        return view('admin.clients', compact('clients'));
    }
}