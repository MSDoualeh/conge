@extends('layouts.app')
@section('title', 'Nouveau Service / Direction')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('departments.index') }}">Services</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Nouveau Service / Direction</h4>
        <a href="{{ route('departments.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
    <div class="card"><div class="card-body p-4">
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-500">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-500">Code</label>
                    <input type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="Ex: DRH">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" required>
                        <option value="service" {{ old('type') === 'service' ? 'selected' : '' }}>Service</option>
                        <option value="direction" {{ old('type') === 'direction' ? 'selected' : '' }}>Direction</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Hiérarchie supérieure</label>
                    <select name="parent_id" class="form-select">
                        <option value="">Aucune (top level)</option>
                        @foreach($parents as $p)
                        <option value="{{ $p->id }}" {{ old('parent_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-500">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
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
