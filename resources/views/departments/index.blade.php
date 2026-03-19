@extends('layouts.app')
@section('title', 'Services / Directions')
@section('breadcrumb')<li class="breadcrumb-item active">Services / Directions</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Services et Directions</h4>
    <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Nouveau</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nom</th><th>Code</th><th>Type</th><th>Hiérarchie</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($departments as $d)
                <tr>
                    <td class="fw-500">{{ $d->name }}</td>
                    <td><code class="small">{{ $d->code ?? '-' }}</code></td>
                    <td><span class="badge {{ $d->type === 'direction' ? 'bg-primary' : 'bg-info text-dark' }}">{{ $d->getTypeLabel() }}</span></td>
                    <td class="small text-muted">{{ $d->parent->name ?? '-' }}</td>
                    <td>
                        @if($d->active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">Actif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle small">Inactif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('departments.edit', $d) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">Aucun service / direction</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($departments->hasPages())<div class="card-footer py-2">{{ $departments->links() }}</div>@endif
</div>
@endsection
