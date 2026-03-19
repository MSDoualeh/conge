@extends('layouts.app')
@section('title', 'Employés')
@section('breadcrumb')
    <li class="breadcrumb-item active">Employés</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Gestion des Employés</h4>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-2"></i>Nouvel employé
    </a>
</div>

<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Rechercher nom, matricule, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">Tous les services</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="active" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Actifs</option>
                    <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactifs</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary btn-sm flex-fill"><i class="bi bi-search me-1"></i>Filtrer</button>
                <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Matricule</th>
                    <th>Nom et Prénom</th>
                    <th>Poste</th>
                    <th>Service</th>
                    <th>Solde congé</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td><code class="small">{{ $emp->matricule }}</code></td>
                    <td>
                        <div class="fw-500">{{ $emp->full_name }}</div>
                        <small class="text-muted">{{ $emp->email }}</small>
                    </td>
                    <td class="small">{{ $emp->position }}</td>
                    <td class="small">{{ $emp->department->name ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $emp->remaining_leave_balance <= 5 ? 'bg-danger' : 'bg-success' }}">
                            {{ $emp->remaining_leave_balance }} / {{ $emp->annual_leave_balance }} j
                        </span>
                    </td>
                    <td>
                        @if($emp->active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">Actif</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle small">Inactif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-light" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-light" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2"></i>Aucun employé trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
    <div class="card-footer py-2">{{ $employees->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
