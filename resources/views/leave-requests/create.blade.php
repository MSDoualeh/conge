@extends('layouts.app')
@section('title', 'Nouvelle Demande de Congé')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leave-requests.index') }}">Demandes</a></li>
    <li class="breadcrumb-item active">Nouvelle demande</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Nouvelle Demande de Congé</h4>
            <a href="{{ route('leave-requests.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i>Retour
            </a>
        </div>

        <form action="{{ route('leave-requests.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-person me-2"></i>Informations Employé</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Employé <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">Sélectionner un employé...</option>
                                @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}
                                    data-balance="{{ $emp->remaining_leave_balance }}">
                                    {{ $emp->full_name }} - {{ $emp->matricule }} ({{ $emp->department->name }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Chef de Service / Direction <span class="text-danger">*</span></label>
                            <select name="chef_id" class="form-select" required>
                                <option value="">Sélectionner le chef destinataire...</option>
                                @foreach($chefs as $chef)
                                <option value="{{ $chef->id }}" {{ old('chef_id') == $chef->id ? 'selected' : '' }}>
                                    {{ $chef->name }} ({{ $chef->department->name ?? '-' }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12" id="balance-info" style="display:none;">
                            <div class="alert alert-info py-2 mb-0 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Solde congé disponible : <strong id="balance-value">-</strong> jours
                            </div>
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
                            <select name="leave_type_id" id="leave_type_id" class="form-select" required>
                                <option value="">Sélectionner un type...</option>
                                @foreach($leaveTypes as $lt)
                                <option value="{{ $lt->id }}"
                                    {{ old('leave_type_id') == $lt->id ? 'selected' : '' }}
                                    data-justification="{{ $lt->justification_required ? '1' : '0' }}"
                                    data-deductible="{{ $lt->deductible ? '1' : '0' }}"
                                    data-maxdays="{{ $lt->max_days ?? '' }}">
                                    {{ $lt->name }}
                                    @if($lt->justification_required) ⚠ (Justificatif requis) @endif
                                </option>
                                @endforeach
                            </select>
                            <div id="leave-type-info" class="mt-2" style="display:none;">
                                <small class="text-muted" id="leave-type-details"></small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Date de début <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-500">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}" required>
                        </div>

                        <div class="col-12" id="days-result" style="display:none;">
                            <div class="alert alert-success py-2 mb-0">
                                <div class="row">
                                    <div class="col-md-6">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        <strong>Jours ouvrables :</strong> <span id="working-days">-</span> jours
                                        <small class="text-muted">(vendredi, samedi et jours fériés exclus)</small>
                                    </div>
                                    <div class="col-md-6">
                                        <i class="bi bi-calendar-arrow-up me-1"></i>
                                        <strong>Date de reprise :</strong> <span id="return-date">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-500">Motif / Remarques</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Motif de la demande (optionnel)...">{{ old('reason') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4" id="justification-card">
                <div class="card-header py-3">
                    <i class="bi bi-paperclip me-2"></i>Justificatif
                    <span id="justification-badge" class="badge bg-warning ms-2" style="display:none;">Obligatoire</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-500">Fichier justificatif <span id="justification-required-star" class="text-danger" style="display:none;">*</span></label>
                        <input type="file" name="justification" id="justification" class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <div class="form-text">Formats acceptés : PDF, JPG, PNG, DOC, DOCX — Max 10 Mo</div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('leave-requests.index') }}" class="btn btn-light">Annuler</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send me-2"></i>Soumettre la demande
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const startDate = document.getElementById('start_date');
const endDate = document.getElementById('end_date');
const leaveTypeSelect = document.getElementById('leave_type_id');
const employeeSelect = document.querySelector('[name="employee_id"]');

function calculateDays() {
    const start = startDate.value;
    const end = endDate.value;
    if (!start || !end || end < start) return;

    fetch(`{{ route('leave-requests.calculate-days') }}?start_date=${start}&end_date=${end}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('working-days').textContent = data.working_days;
            document.getElementById('return-date').textContent = data.return_date;
            document.getElementById('days-result').style.display = 'block';
        });
}

startDate.addEventListener('change', calculateDays);
endDate.addEventListener('change', calculateDays);

leaveTypeSelect.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const justReq = opt.dataset.justification === '1';
    const deductible = opt.dataset.deductible === '1';
    const maxDays = opt.dataset.maxdays;

    document.getElementById('justification-badge').style.display = justReq ? 'inline-block' : 'none';
    document.getElementById('justification-required-star').style.display = justReq ? 'inline' : 'none';
    document.getElementById('justification').required = justReq;

    let details = [];
    if (deductible) details.push('Déductible du solde congé');
    else details.push('Non déductible du solde');
    if (maxDays) details.push(`Maximum : ${maxDays} jours`);

    const infoEl = document.getElementById('leave-type-info');
    if (this.value) {
        document.getElementById('leave-type-details').textContent = details.join(' | ');
        infoEl.style.display = 'block';
    } else {
        infoEl.style.display = 'none';
    }
});

employeeSelect.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const balance = opt.dataset.balance;
    if (balance !== undefined && this.value) {
        document.getElementById('balance-value').textContent = balance;
        document.getElementById('balance-info').style.display = 'block';
    } else {
        document.getElementById('balance-info').style.display = 'none';
    }
});
</script>
@endpush
