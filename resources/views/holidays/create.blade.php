@extends('layouts.app')
@section('title', 'Ajouter Jour Férié')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('holidays.index') }}">Jours fériés</a></li>
    <li class="breadcrumb-item active">Ajouter</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Ajouter un Jour Férié</h4>
        <a href="{{ route('holidays.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
    <div class="card"><div class="card-body p-4">
        <form action="{{ route('holidays.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-500">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Ex: Fête du Travail">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="recurring" value="1" id="recurring" {{ old('recurring') ? 'checked' : '' }}>
                        <label class="form-check-label" for="recurring">
                            <strong>Récurrent</strong> chaque année
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-500">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('holidays.index') }}" class="btn btn-light">Annuler</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Enregistrer</button>
                </div>
            </div>
        </form>
    </div></div>
</div></div>
@endsection
