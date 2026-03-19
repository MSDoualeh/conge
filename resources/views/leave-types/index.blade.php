@extends('layouts.app')
@section('title', 'Types de Congé')
@section('breadcrumb')<li class="breadcrumb-item active">Types de congé</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Types de Congé</h4>
    <a href="{{ route('leave-types.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Nouveau type</a>
</div>

<div class="row g-3">
    @forelse($leaveTypes as $lt)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge" style="background:{{ $lt->color }}">{{ $lt->code }}</span>
                            @if(!$lt->active)<span class="badge bg-secondary small">Inactif</span>@endif
                        </div>
                        <h6 class="fw-bold mb-0">{{ $lt->name }}</h6>
                    </div>
                    <a href="{{ route('leave-types.edit', $lt) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                </div>
                @if($lt->description)
                <p class="text-muted small mb-3">{{ $lt->description }}</p>
                @endif
                <div class="d-flex flex-wrap gap-1">
                    @if($lt->deductible)
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle small">Déductible</span>
                    @else
                        <span class="badge bg-info-subtle text-info border border-info-subtle small">Non déductible</span>
                    @endif
                    @if($lt->justification_required)
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle small">Justificatif requis</span>
                    @endif
                    @if($lt->max_days)
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle small">Max {{ $lt->max_days }}j</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><p class="text-center text-muted py-5">Aucun type de congé configuré</p></div>
    @endforelse
</div>

@if($leaveTypes->hasPages())
<div class="mt-4">{{ $leaveTypes->links() }}</div>
@endif
@endsection
