<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vérification Titre de Congé</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-body p-4 text-center">
                    @if(in_array($leaveRequest->status, ['daf_approved', 'generated']))
                    <div class="mb-3">
                        <i class="bi bi-patch-check-fill text-success" style="font-size:4rem;"></i>
                    </div>
                    <h4 class="text-success fw-bold mb-1">Document Authentifié</h4>
                    <p class="text-muted mb-4">Ce titre de congé est valide et authentifié</p>
                    @else
                    <div class="mb-3">
                        <i class="bi bi-x-circle-fill text-danger" style="font-size:4rem;"></i>
                    </div>
                    <h4 class="text-danger fw-bold mb-1">Document Non Valide</h4>
                    <p class="text-muted mb-4">Ce document n'est pas encore approuvé</p>
                    @endif

                    <div class="text-start bg-light rounded p-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <small class="text-muted">Référence</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->reference }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Type de congé</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->leaveType->name }}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Employé</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->employee->full_name }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Du</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->start_date->format('d/m/Y') }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Au</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->end_date->format('d/m/Y') }}</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Durée</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->working_days }} jours</p>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Reprise</small>
                                <p class="fw-bold mb-1">{{ $leaveRequest->return_date?->format('d/m/Y') ?? '-' }}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Service</small>
                                <p class="fw-bold mb-0">{{ $leaveRequest->employee->department->name }}</p>
                            </div>
                        </div>
                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Vérification effectuée le {{ now()->format('d/m/Y à H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
