@extends('layouts.app')
@section('title', 'Modifier Employé')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Employés</a></li>
    <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->full_name }}</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Modifier — {{ $employee->full_name }}</h4>
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        </div>
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-person me-2"></i>Informations personnelles</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-500">Matricule *</label>
                            <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $employee->matricule) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Genre *</label>
                            <select name="gender" class="form-select" required>
                                <option value="M" {{ old('gender', $employee->gender) === 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('gender', $employee->gender) === 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Prénom *</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Nom *</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-briefcase me-2"></i>Informations professionnelles</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Poste *</label>
                            <input type="text" name="position" class="form-control" value="{{ old('position', $employee->position) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Service *</label>
                            <select name="department_id" class="form-select" required>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Date d'embauche *</label>
                            <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Solde annuel</label>
                            <input type="number" name="annual_leave_balance" class="form-control" value="{{ old('annual_leave_balance', $employee->annual_leave_balance) }}" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Solde restant</label>
                            <input type="number" name="remaining_leave_balance" class="form-control" value="{{ old('remaining_leave_balance', $employee->remaining_leave_balance) }}" min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Compte utilisateur</label>
                            <select name="user_id" class="form-select">
                                <option value="">Aucun</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $employee->user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Statut</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="active" value="1"
                                       {{ old('active', $employee->active) ? 'checked' : '' }}>
                                <label class="form-check-label">Employé actif</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('employees.show', $employee) }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
