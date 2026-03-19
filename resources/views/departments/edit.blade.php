@extends('layouts.app')
@section('title', 'Modifier Service / Direction')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Services</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Modifier — {{ $department->name }}</h4>
        <a href="{{ route('departments.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
    <div class="card"><div class="card-body p-4">
        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-500">Nom *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-500">Code</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $department->code) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="service" {{ old('type', $department->type) === 'service' ? 'selected' : '' }}>Service</option>
                        <option value="direction" {{ old('type', $department->type) === 'direction' ? 'selected' : '' }}>Direction</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Hiérarchie supérieure</label>
                    <select name="parent_id" class="form-select">
                        <option value="">Aucune</option>
                        @foreach($parents as $p)
                        <option value="{{ $p->id }}" {{ old('parent_id', $department->parent_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="active" value="1" {{ old('active', $department->active) ? 'checked' : '' }}>
                        <label class="form-check-label"><strong>Actif</strong></label>
                    </div>
                </div>
                <div class="col-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('departments.index') }}" class="btn btn-light">Annuler</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Enregistrer</button>
                </div>
            </div>
        </form>
    </div></div>
</div></div>
@endsection
