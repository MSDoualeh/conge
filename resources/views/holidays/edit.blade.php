@extends('layouts.app')
@section('title', 'Modifier Jour Férié')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('holidays.index') }}">Jours fériés</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Modifier — {{ $holiday->name }}</h4>
        <a href="{{ route('holidays.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>
    <div class="card"><div class="card-body p-4">
        <form action="{{ route('holidays.update', $holiday) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-500">Nom *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $holiday->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Date *</label>
                    <input type="date" name="date" class="form-control" value="{{ old('date', $holiday->date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="recurring" value="1"
                               {{ old('recurring', $holiday->recurring) ? 'checked' : '' }}>
                        <label class="form-check-label"><strong>Récurrent</strong> chaque année</label>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-500">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $holiday->description) }}</textarea>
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
