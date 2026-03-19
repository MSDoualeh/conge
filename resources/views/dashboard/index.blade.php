@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('breadcrumb')
    <li class="breadcrumb-item active">Tableau de bord</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Tableau de bord</h4>
        <p class="text-muted small mb-0">Bienvenue, {{ auth()->user()->name }}</p>
    </div>
    @if(auth()->user()->hasAnyRole(['super_admin','admin_rh','agent_rh']))
    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle demande
    </a>
    @endif
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    @if(isset($stats['total_requests']))
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Total Demandes</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_requests'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-file-earmark-text text-primary fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">En attente</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending_requests'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-clock text-warning fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Approuvées</p>
                        <h3 class="fw-bold mb-0 text-success">{{ $stats['approved_requests'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-check-circle text-success fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Employés actifs</p>
                        <h3 class="fw-bold mb-0">{{ $stats['total_employees'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-info bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-people text-info fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['pending_my_validation']))
    <div class="col-12 col-md-6">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">En attente de ma validation</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending_my_validation'] }}</h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-hourglass-split text-warning fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['my_balance']))
    <div class="col-6 col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Mon solde congés</p>
                        <h3 class="fw-bold mb-0">{{ $stats['my_balance'] }} <span class="fs-6 text-muted">jours</span></h3>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10" style="width:48px;height:48px;">
                        <i class="bi bi-calendar-check text-success fs-5"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Recent Requests Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Demandes récentes</h6>
        <a href="{{ route('leave-requests.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Référence</th>
                    <th>Employé</th>
                    <th>Type</th>
                    <th>Période</th>
                    <th>Jours</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentRequests as $req)
                <tr>
                    <td><code class="small">{{ $req->reference }}</code></td>
                    <td>
                        <span class="fw-500">{{ $req->employee->full_name ?? '-' }}</span>
                        <br><small class="text-muted">{{ $req->employee->department->name ?? '' }}</small>
                    </td>
                    <td>
                        <span class="badge" style="background:{{ $req->leaveType->color ?? '#6c757d' }}">
                            {{ $req->leaveType->name ?? '-' }}
                        </span>
                    </td>
                    <td class="small">
                        {{ $req->start_date->format('d/m/Y') }} → {{ $req->end_date->format('d/m/Y') }}
                    </td>
                    <td class="fw-bold">{{ $req->working_days }}</td>
                    <td>
                        <span class="badge bg-{{ $req->status_badge }} badge-status">
                            {{ $req->status_label }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('leave-requests.show', $req) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Aucune demande récente
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
