@extends('layouts.app')
@section('title', 'Jours Fériés')
@section('breadcrumb')<li class="breadcrumb-item active">Jours fériés</li>@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Jours Fériés</h4>
    <a href="{{ route('holidays.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Ajouter</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Nom</th><th>Date</th><th>Récurrent</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($holidays as $h)
                <tr>
                    <td class="fw-500">{{ $h->name }}</td>
                    <td>{{ $h->date->format('d/m/Y') }}</td>
                    <td>
                        @if($h->recurring)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Annuel</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Ponctuel</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $h->description ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('holidays.edit', $h) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('holidays.destroy', $h) }}" method="POST" onsubmit="return confirm('Supprimer ce jour férié ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2"></i>Aucun jour férié configuré</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($holidays->hasPages())
    <div class="card-footer py-2">{{ $holidays->links() }}</div>
    @endif
</div>
@endsection
