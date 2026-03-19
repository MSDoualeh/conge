@extends('layouts.app')
@section('title', $employee->full_name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employés</a></li>
    <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ $employee->full_name }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width:80px;height:80px;">
                    <span class="fs-2 fw-bold text-primary">{{ strtoupper(substr($employee->first_name, 0, 1)) }}</span>
                </div>
                <h5 class="fw-bold">{{ $employee->full_name }}</h5>
                <p class="text-muted mb-1">{{ $employee->position }}</p>
                <p class="text-muted small">{{ $employee->department->name ?? '-' }}</p>
                @if($employee->active)
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Actif</span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactif</span>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-calendar-check me-2"></i>Solde Congés</div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Solde annuel</span>
                    <span class="fw-bold">{{ $employee->annual_leave_balance }}j</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="small text-muted">Solde restant</span>
                    <span class="fw-bold {{ $employee->remaining_leave_balance <= 5 ? 'text-danger' : 'text-success' }}">{{ $employee->remaining_leave_balance }}j</span>
                </div>
                <div class="progress" style="height:8px;">
                    @php $pct = $employee->annual_leave_balance > 0 ? ($employee->remaining_leave_balance / $employee->annual_leave_balance * 100) : 0; @endphp
                    <div class="progress-bar {{ $pct <= 25 ? 'bg-danger' : ($pct <= 50 ? 'bg-warning' : 'bg-success') }}"
                         style="width:{{ $pct }}%"></div>
                </div>
                <small class="text-muted d-block mt-1 text-end">{{ number_format($pct, 0) }}% disponible</small>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-info-circle me-2"></i>Informations</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Matricule</p>
                        <p class="fw-500"><code>{{ $employee->matricule }}</code></p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Email</p>
                        <p class="fw-500">{{ $employee->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Téléphone</p>
                        <p class="fw-500">{{ $employee->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Date d'embauche</p>
                        <p class="fw-500">{{ $employee->hire_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Compte utilisateur</p>
                        <p class="fw-500">{{ $employee->user->name ?? 'Non lié' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Genre</p>
                        <p class="fw-500">{{ $employee->gender === 'M' ? 'Masculin' : 'Féminin' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between">
                <span><i class="bi bi-file-earmark-text me-2"></i>Demandes de congé</span>
                <span class="badge bg-secondary">{{ $employee->leaveRequests->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Référence</th><th>Type</th><th>Période</th><th>Jours</th><th>Statut</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse($employee->leaveRequests->take(10) as $req)
                        <tr>
                            <td><code class="small">{{ $req->reference }}</code></td>
                            <td><span class="badge" style="background:{{ $req->leaveType->color }}">{{ $req->leaveType->code }}</span></td>
                            <td class="small">{{ $req->start_date->format('d/m/Y') }} → {{ $req->end_date->format('d/m/Y') }}</td>
                            <td>{{ $req->working_days }}j</td>
                            <td><span class="badge bg-{{ $req->status_badge }} badge-status">{{ Str::limit($req->status_label, 25) }}</span></td>
                            <td><a href="{{ route('leave-requests.show', $req) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-3 text-muted small">Aucune demande</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
