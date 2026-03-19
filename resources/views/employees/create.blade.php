@extends('layouts.app')
@section('title', 'Nouvel Employé')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employés</a></li>
    <li class="breadcrumb-item active">Nouveau</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Nouvel Employé</h4>
            <a href="{{ route('employees.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        </div>
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-person me-2"></i>Informations personnelles</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-500">Matricule <span class="text-danger">*</span></label>
                            <input type="text" name="matricule" class="form-control" value="{{ old('matricule') }}" required placeholder="EMP-XXX">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Genre <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select" required>
                                <option value="M" {{ old('gender') === 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender') === 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Prénom <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Nom <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Adresse</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-briefcase me-2"></i>Informations professionnelles</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Poste / Fonction <span class="text-danger">*</span></label>
                            <input type="text" name="position" class="form-control" value="{{ old('position') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Service / Direction <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select" required>
                                <option value="">Sélectionner...</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Date d'embauche <span class="text-danger">*</span></label>
                            <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Solde congé annuel <span class="text-danger">*</span></label>
                            <input type="number" name="annual_leave_balance" class="form-control" value="{{ old('annual_leave_balance', 30) }}" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Compte utilisateur</label>
                            <select name="user_id" class="form-select">
                                <option value="">Aucun compte lié</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('employees.index') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-2"></i>Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
