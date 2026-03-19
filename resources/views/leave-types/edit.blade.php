@extends('layouts.app')
@section('title', 'Modifier Type de Congé')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leave-types.index') }}">Types de congé</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Modifier — {{ $leaveType->name }}</h4>
            <a href="{{ route('leave-types.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('leave-types.update', $leaveType) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-500">Nom *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $leaveType->name) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Code *</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $leaveType->code) }}" required style="text-transform:uppercase;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Description</label>
                            <textarea name="description" class="form-control" rows="2">{{ old('description', $leaveType->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Couleur</label>
                            <input type="color" name="color" class="form-control form-control-color" value="{{ old('color', $leaveType->color) }}" style="height:38px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Nombre max de jours</label>
                            <input type="number" name="max_days" class="form-control" value="{{ old('max_days', $leaveType->max_days) }}" min="1">
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="deductible" value="1"
                                       {{ old('deductible', $leaveType->deductible) ? 'checked' : '' }}>
                                <label class="form-check-label"><strong>Déductible</strong></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="justification_required" value="1"
                                       {{ old('justification_required', $leaveType->justification_required) ? 'checked' : '' }}>
                                <label class="form-check-label"><strong>Justificatif obligatoire</strong></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="active" value="1"
                                       {{ old('active', $leaveType->active) ? 'checked' : '' }}>
                                <label class="form-check-label"><strong>Actif</strong></label>
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                            <a href="{{ route('leave-types.index') }}" class="btn btn-light">Annuler</a>
                            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Enregistrer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
