<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gestion des Congés') }} - @yield('title', 'Tableau de Bord')</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @php $primaryColor = \App\Models\AppSetting::get('primary_color', '#1a5276'); @endphp

    <style>
        :root { --primary: {{ $primaryColor }}; --sidebar-width: 265px; }
        body { font-family: 'Inter', sans-serif; background: #f5f6fa; }
        .sidebar { width: var(--sidebar-width); background: var(--primary); min-height: 100vh; position: fixed; top: 0; left: 0; z-index: 1000; overflow-y: auto; transition: transform .3s ease; }
        .sidebar .nav-link { color: rgba(255,255,255,.75); padding: .6rem 1.2rem; border-radius: 8px; margin: 1px 10px; font-size: .875rem; transition: all .2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.18); }
        .sidebar .nav-link .bi { width: 18px; text-align: center; margin-right: 8px; }
        .sidebar-brand { padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,.12); }
        .brand-title { color: #fff; font-weight: 700; font-size: .95rem; line-height: 1.2; }
        .brand-subtitle { color: rgba(255,255,255,.55); font-size: .7rem; }
        .nav-section-title { color: rgba(255,255,255,.4); font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; padding: .8rem 1.5rem .2rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #eaecf0; padding: .7rem 1.5rem; position: sticky; top: 0; z-index: 999; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.07); border-radius: 12px; }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; font-weight: 600; border-radius: 12px 12px 0 0 !important; }
        .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .05em; color: #6b7280; font-weight: 600; border-bottom: 2px solid #f0f0f0; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { opacity: .9; border-color: var(--primary); background: var(--primary); }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: translateX(0); } .main-content { margin-left: 0; } }
    </style>
    @stack('styles')
</head>
<body>
<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        @php $logoPath = \App\Models\AppSetting::get('logo_path'); @endphp
        @if($logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath))
            <img src="{{ \Illuminate\Support\Facades\Storage::url($logoPath) }}" alt="Logo" class="mb-2" style="max-height:48px;max-width:100%;">
        @else
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-calendar2-check-fill text-white" style="font-size:1.5rem;"></i>
            </div>
        @endif
        <div class="brand-title">{{ \App\Models\AppSetting::get('institution_name', 'Mon Organisation') }}</div>
        <div class="brand-subtitle">Gestion des Congés</div>
    </div>
    <div class="py-2">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i>Tableau de bord
                </a>
            </li>
            <div class="nav-section-title">Congés</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('leave-requests.*') ? 'active' : '' }}" href="{{ route('leave-requests.index') }}">
                    <i class="bi bi-file-earmark-text"></i>Demandes de congé
                </a>
            </li>
            @if(auth()->user()->hasAnyRole(['super_admin','admin_rh','agent_rh','chef_rh']))
            <div class="nav-section-title">RH</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                    <i class="bi bi-people"></i>Employés
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" href="{{ route('departments.index') }}">
                    <i class="bi bi-building"></i>Services / Directions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('leave-types.*') ? 'active' : '' }}" href="{{ route('leave-types.index') }}">
                    <i class="bi bi-tags"></i>Types de congé
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('holidays.*') ? 'active' : '' }}" href="{{ route('holidays.index') }}">
                    <i class="bi bi-calendar-x"></i>Jours fériés
                </a>
            </li>
            @endif
            @if(auth()->user()->hasAnyRole(['super_admin','admin_rh']))
            <div class="nav-section-title">Administration</div>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-person-gear"></i>Utilisateurs
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                    <i class="bi bi-gear"></i>Paramètres
                </a>
            </li>
            @endif
        </ul>
    </div>
</nav>

<div class="main-content">
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
            <nav aria-label="breadcrumb" class="d-none d-md-flex">
                <ol class="breadcrumb mb-0 small">@yield('breadcrumb')</ol>
            </nav>
        </div>
        <div class="dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:.75rem;background:var(--primary)!important;">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                <span class="d-none d-md-inline small fw-500">{{ auth()->user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                <li><h6 class="dropdown-header small">{{ auth()->user()->role_name }}</h6></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="dropdown-item text-danger small" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="p-3 p-md-4">
        @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $type => $cls)
            @if(session($type))
                <div class="alert alert-{{ $cls }} alert-dismissible fade show" role="alert">
                    @if($type === 'success') <i class="bi bi-check-circle-fill me-2"></i>
                    @elseif($type === 'error') <i class="bi bi-x-circle-fill me-2"></i>
                    @else <i class="bi bi-info-circle-fill me-2"></i>
                    @endif
                    {{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Erreurs :</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach($errors->all() as $error)<li class="small">{{ $error }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('show');
});
</script>
@stack('scripts')
</body>
</html>
