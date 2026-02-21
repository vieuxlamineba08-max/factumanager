{{-- resources/views/layouts/app.blade.php --}}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FactuManager - @yield('title', 'Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- App CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <div class="logo">
            <h4>Factu<span>Manager</span></h4>
        </div>

        <div class="nav-section">Menu Principal</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <a href="{{ route('clients.index') }}"
           class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Clients
        </a>

        <a href="{{ route('products.index') }}"
           class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Produits
        </a>

        <a href="{{ route('invoices.index') }}"
           class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Factures
        </a>

        @if(auth()->user()->isAdmin())
            <div class="nav-section">Administration</div>

            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <i class="bi bi-shield-lock-fill"></i> Admin Panel
            </a>

            <a href="{{ route('admin.users') }}" class="nav-link">
                <i class="bi bi-person-gear"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.invoices') }}" class="nav-link">
                <i class="bi bi-receipt-cutoff"></i> Toutes les Factures
            </a>
            <a href="{{ route('admin.clients') }}" class="nav-link">
                <i class="bi bi-people-fill"></i> Tous les Clients
            </a>

        @endif

        <div class="nav-section">Compte</div>

        <a href="{{ route('profile.edit') }}" class="nav-link">
            <i class="bi bi-person-circle"></i> Mon Profil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="main-content">

        {{-- Top Navbar --}}
        <div class="top-navbar">
            <div>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
                <span class="breadcrumb-text">@yield('breadcrumb', 'Accueil')</span>
            </div>
            <div class="user-menu">
                <div class="text-end">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- App JS --}}
    <script src="{{ asset('js/app.js') }}"></script>

    @yield('scripts')
</body>
</html>