@extends('layouts.app')
@section('title', 'Modifier la Demande')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leave-requests.index') }}">Demandes</a></li>
    <li class="breadcrumb-item"><a href="{{ route('leave-requests.show', $leaveRequest) }}">{{ $leaveRequest->reference }}</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Modifier la Demande</h4>
            <a href="{{ route('leave-requests.show', $leaveRequest) }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Retour
            </a>
        </div>

        <form action="{{ route('leave-requests.update', $leaveRequest) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-person me-2"></i>Informations Employé</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Employé <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-select" required>
                                @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $leaveRequest->employee_id) == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} - {{ $emp->matricule }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Chef de Service <span class="text-danger">*</span></label>
                            <select name="chef_id" class="form-select" required>
                                @foreach($chefs as $chef)
                                <option value="{{ $chef->id }}" {{ old('chef_id', $leaveRequest->chef_id) == $chef->id ? 'selected' : '' }}>
                                    {{ $chef->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-calendar-range me-2"></i>Détails du Congé</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Type de congé <span class="text-danger">*</span></label>
                            <select name="leave_type_id" class="form-select" required>
                                @foreach($leaveTypes as $lt)
                                <option value="{{ $lt->id }}" {{ old('leave_type_id', $leaveRequest->leave_type_id) == $lt->id ? 'selected' : '' }}
                                    data-justification="{{ $lt->justification_required ? '1' : '0' }}">
                                    {{ $lt->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control"
                                   value="{{ old('start_date', $leaveRequest->start_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date" class="form-control"
                                   value="{{ old('end_date', $leaveRequest->end_date->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Motif</label>
                            <textarea name="reason" class="form-control" rows="3">{{ old('reason', $leaveRequest->reason) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-paperclip me-2"></i>Justificatif</div>
                <div class="card-body">
                    @if($leaveRequest->documents->isNotEmpty())
                    <div class="mb-3">
                        <p class="small text-muted mb-1">Justificatif actuel :</p>
                        @foreach($leaveRequest->documents as $doc)
                        <div class="d-flex align-items-center gap-2 p-2 bg-light rounded mb-1">
                            <i class="bi bi-file-earmark text-primary"></i>
                            <span class="small">{{ $doc->original_name }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif
                    <input type="file" name="justification" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <div class="form-text">Laisser vide pour conserver l'existant</div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('leave-requests.show', $leaveRequest) }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-2"></i>Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
