@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('breadcrumb')<li class="breadcrumb-item active">Utilisateurs</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gestion des Utilisateurs</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-2"></i>Nouvel utilisateur</a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Rechercher nom, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select form-select-sm">
                    <option value="">Tous les rôles</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Filtrer</button>
                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Service</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:32px;height:32px;flex-shrink:0;">
                                <span class="small fw-bold text-primary">{{ strtoupper(substr($u->name,0,1)) }}</span>
                            </div>
                            <div>
                                <div class="fw-500">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->phone ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="small">{{ $u->email }}</td>
                    <td>
                        @foreach($u->roles as $role)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle small">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td class="small text-muted">{{ $u->department->name ?? '-' }}</td>
                    <td>
                        @if($u->active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">Actif</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle small">Inactif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('users.edit', $u) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Aucun utilisateur trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="card-footer py-2">{{ $users->withQueryString()->links() }}</div>@endif
</div>
@endsection
