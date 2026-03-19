@extends('layouts.app')
@section('title', 'Demandes de Congé')
@section('breadcrumb')
    <li class="breadcrumb-item active">Demandes de congé</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Demandes de congé</h4>
    @if(auth()->user()->hasAnyRole(['super_admin','admin_rh','agent_rh']))
    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle demande
    </a>
    @endif
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('leave-requests.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-600 mb-1">Statut</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente (Chef)</option>
                    <option value="chef_approved" {{ request('status') == 'chef_approved' ? 'selected' : '' }}>Approuvé Chef</option>
                    <option value="chef_rejected" {{ request('status') == 'chef_rejected' ? 'selected' : '' }}>Rejeté Chef</option>
                    <option value="rh_chef_approved" {{ request('status') == 'rh_chef_approved' ? 'selected' : '' }}>Approuvé Chef RH</option>
                    <option value="daf_approved" {{ request('status') == 'daf_approved' ? 'selected' : '' }}>Approuvé DAF</option>
                    <option value="generated" {{ request('status') == 'generated' ? 'selected' : '' }}>Titre généré</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-600 mb-1">Type de congé</label>
                <select name="leave_type_id" class="form-select form-select-sm">
                    <option value="">Tous les types</option>
                    @foreach($leaveTypes as $lt)
                    <option value="{{ $lt->id }}" {{ request('leave_type_id') == $lt->id ? 'selected' : '' }}>{{ $lt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-600 mb-1">Date début</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-600 mb-1">Date fin</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="bi bi-search me-1"></i>Filtrer
                </button>
                <a href="{{ route('leave-requests.index') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Référence</th>
                    <th>Employé</th>
                    <th>Type</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Jours</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td><code class="small fw-bold">{{ $req->reference }}</code></td>
                    <td>
                        <div class="fw-500">{{ $req->employee->full_name ?? '-' }}</div>
                        <small class="text-muted">{{ $req->employee->department->name ?? '' }}</small>
                    </td>
                    <td>
                        <span class="badge" style="background:{{ $req->leaveType->color ?? '#6c757d' }}">
                            {{ $req->leaveType->code ?? '-' }}
                        </span>
                    </td>
                    <td class="small">{{ $req->start_date->format('d/m/Y') }}</td>
                    <td class="small">{{ $req->end_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-secondary">{{ $req->working_days }}j</span></td>
                    <td>
                        <span class="badge bg-{{ $req->status_badge }} badge-status">
                            {{ Str::limit($req->status_label, 30) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('leave-requests.show', $req) }}" class="btn btn-sm btn-light" title="Voir">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(in_array($req->status, ['daf_approved','generated']))
                            <a href="{{ route('leave-requests.pdf', $req) }}" class="btn btn-sm btn-success" title="Télécharger PDF">
                                <i class="bi bi-file-pdf"></i>
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Aucune demande trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="card-footer py-2">
        {{ $requests->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
