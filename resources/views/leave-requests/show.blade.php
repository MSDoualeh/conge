@extends('layouts.app')
@section('title', 'Demande ' . $leaveRequest->reference)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leave-requests.index') }}">Demandes</a></li>
    <li class="breadcrumb-item active">{{ $leaveRequest->reference }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">{{ $leaveRequest->reference }}</h4>
        <span class="badge bg-{{ $leaveRequest->status_badge }} badge-status mt-1">{{ $leaveRequest->status_label }}</span>
    </div>
    <div class="d-flex gap-2">
        @if(in_array($leaveRequest->status, ['pending','chef_returned','rh_chef_returned']) && auth()->user()->hasAnyRole(['super_admin','admin_rh','agent_rh']))
        <a href="{{ route('leave-requests.edit', $leaveRequest) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        @endif
        @if(in_array($leaveRequest->status, ['daf_approved','generated']))
        <a href="{{ route('leave-requests.pdf', $leaveRequest) }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-pdf me-1"></i>Télécharger PDF
        </a>
        @endif
        <a href="{{ route('leave-requests.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Main Info -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-info-circle me-2"></i>Informations de la demande</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Employé</p>
                        <p class="fw-bold mb-0">{{ $leaveRequest->employee->full_name }}</p>
                        <small class="text-muted">{{ $leaveRequest->employee->matricule }} — {{ $leaveRequest->employee->position }}</small>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Service / Direction</p>
                        <p class="fw-500 mb-0">{{ $leaveRequest->employee->department->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Type de congé</p>
                        <span class="badge fs-6" style="background:{{ $leaveRequest->leaveType->color }}">
                            {{ $leaveRequest->leaveType->name }}
                        </span>
                        <div class="mt-1">
                            @if($leaveRequest->leaveType->deductible)
                                <span class="badge bg-warning text-dark small">Déductible</span>
                            @else
                                <span class="badge bg-info small">Non déductible</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Chef de Service destinataire</p>
                        <p class="fw-500 mb-0">{{ $leaveRequest->chef->name ?? '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Date de début</p>
                        <p class="fw-bold mb-0">{{ $leaveRequest->start_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Date de fin</p>
                        <p class="fw-bold mb-0">{{ $leaveRequest->end_date->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <p class="text-muted small mb-1">Date de reprise</p>
                        <p class="fw-bold mb-0 text-success">{{ $leaveRequest->return_date ? $leaveRequest->return_date->format('d/m/Y') : '-' }}</p>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-light border py-2 mb-0">
                            <strong>{{ $leaveRequest->working_days }} jours ouvrables</strong>
                            <small class="text-muted ms-2">(vendredi, samedi et jours fériés exclus)</small>
                        </div>
                    </div>
                    @if($leaveRequest->reason)
                    <div class="col-12">
                        <p class="text-muted small mb-1">Motif</p>
                        <p class="mb-0">{{ $leaveRequest->reason }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Documents -->
        @if($leaveRequest->documents->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-paperclip me-2"></i>Justificatifs</div>
            <div class="card-body">
                @foreach($leaveRequest->documents as $doc)
                <div class="d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark text-primary fs-5"></i>
                        <div>
                            <div class="small fw-500">{{ $doc->original_name }}</div>
                            <small class="text-muted">{{ number_format($doc->file_size / 1024, 1) }} Ko</small>
                        </div>
                    </div>
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($doc->file_path) }}"
                       target="_blank" class="btn btn-sm btn-light">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Workflow Actions -->
        @php $user = auth()->user(); $step = $leaveRequest->current_step; $status = $leaveRequest->status; @endphp

        @if(
            ($step === 'chef' && $user->hasRole('chef_service') && $leaveRequest->chef_id === $user->id && $status === 'pending') ||
            ($step === 'rh_chef' && $user->hasRole('chef_rh') && $status === 'chef_approved') ||
            ($step === 'daf' && $user->hasRole('daf') && $status === 'rh_chef_approved') ||
            $user->hasAnyRole(['super_admin','admin_rh'])
        )
        <div class="card mb-4">
            <div class="card-header py-3 bg-light">
                <i class="bi bi-check2-circle me-2"></i>Actions de Validation
                <span class="badge bg-warning ms-2">
                    @if($step === 'chef') Étape : Chef de Service
                    @elseif($step === 'rh_chef') Étape : Chef RH
                    @elseif($step === 'daf') Étape : DAF
                    @endif
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Approve -->
                    <div class="col-md-12">
                        <form action="{{ route('leave-requests.approve', $leaveRequest) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <textarea name="comment" class="form-control" rows="2" placeholder="Commentaire (optionnel)..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100"
                                    onclick="return confirm('Confirmer l\'approbation de cette demande ?')">
                                <i class="bi bi-check-circle me-2"></i>Approuver
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6">
                        <form action="{{ route('leave-requests.return', $leaveRequest) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <textarea name="comment" class="form-control" rows="2" placeholder="Motif du retour *" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-info text-white w-100"
                                    onclick="return confirm('Retourner pour correction ?')">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Retourner pour correction
                            </button>
                        </form>
                    </div>

                    <div class="col-md-6">
                        <form action="{{ route('leave-requests.reject', $leaveRequest) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <textarea name="comment" class="form-control" rows="2" placeholder="Motif du rejet *" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('Confirmer le rejet de cette demande ?')">
                                <i class="bi bi-x-circle me-2"></i>Rejeter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Workflow Timeline -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header py-3"><i class="bi bi-diagram-3 me-2"></i>Workflow</div>
            <div class="card-body">
                @php
                    $steps = [
                        ['key' => 'submitted', 'label' => 'Saisie RH', 'icon' => 'pencil-square'],
                        ['key' => 'chef', 'label' => 'Chef de Service', 'icon' => 'person-check'],
                        ['key' => 'rh_chef', 'label' => 'Chef RH', 'icon' => 'person-badge'],
                        ['key' => 'daf', 'label' => 'DAF', 'icon' => 'shield-check'],
                        ['key' => 'generated', 'label' => 'Titre Généré', 'icon' => 'file-pdf'],
                    ];
                    $completedSteps = [];
                    if(in_array($leaveRequest->status, ['pending','chef_approved','chef_rejected','chef_returned','rh_chef_approved','rh_chef_rejected','rh_chef_returned','daf_approved','daf_rejected','generated'])) $completedSteps[] = 'submitted';
                    if(in_array($leaveRequest->status, ['chef_approved','rh_chef_approved','rh_chef_rejected','rh_chef_returned','daf_approved','daf_rejected','generated'])) $completedSteps[] = 'chef';
                    if(in_array($leaveRequest->status, ['rh_chef_approved','daf_approved','daf_rejected','generated'])) $completedSteps[] = 'rh_chef';
                    if(in_array($leaveRequest->status, ['daf_approved','generated'])) $completedSteps[] = 'daf';
                    if($leaveRequest->status === 'generated') $completedSteps[] = 'generated';
                @endphp

                <div class="timeline">
                    @foreach($steps as $i => $step)
                    <div class="d-flex gap-3 mb-3">
                        <div class="d-flex flex-column align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center
                                {{ in_array($step['key'], $completedSteps) ? 'bg-success text-white' : 'bg-light text-muted border' }}"
                                style="width:36px;height:36px;flex-shrink:0;">
                                <i class="bi bi-{{ $step['icon'] }} small"></i>
                            </div>
                            @if($i < count($steps)-1)
                            <div class="border-start {{ in_array($step['key'], $completedSteps) ? 'border-success' : 'border-secondary' }} border-2"
                                 style="height:24px;margin-top:2px;"></div>
                            @endif
                        </div>
                        <div class="pt-1">
                            <div class="small fw-600">{{ $step['label'] }}</div>
                            @php
                                $approval = $leaveRequest->approvals->where('step', $step['key'])->first();
                                $isCreation = $step['key'] === 'submitted';
                            @endphp
                            @if($isCreation && $leaveRequest->creator)
                                <small class="text-muted">{{ $leaveRequest->creator->name }}<br>{{ $leaveRequest->created_at->format('d/m/Y H:i') }}</small>
                            @elseif($approval)
                                <small class="text-muted">{{ $approval->user->name }}</small><br>
                                <span class="badge bg-{{ $approval->action_badge }} badge-status">{{ $approval->action_label }}</span>
                                <small class="text-muted d-block">{{ $approval->acted_at?->format('d/m/Y H:i') }}</small>
                                @if($approval->comment)
                                    <small class="text-muted fst-italic">"{{ $approval->comment }}"</small>
                                @endif
                            @else
                                <small class="text-muted">En attente</small>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- QR Code for verified requests -->
        @if(in_array($leaveRequest->status, ['daf_approved','generated']))
        <div class="card">
            <div class="card-header py-3"><i class="bi bi-qr-code me-2"></i>Vérification QR</div>
            <div class="card-body text-center">
                <p class="small text-muted mb-2">Scannez pour vérifier ce document</p>
                <div class="border rounded p-2 d-inline-block">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(130)->generate(route('leave-requests.verify', $leaveRequest->qr_token)) !!}
                </div>
                <div class="mt-2">
                    <a href="{{ route('leave-requests.verify', $leaveRequest->qr_token) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Lien de vérification
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
