<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11pt; color: #222; }
        .page { padding: 20mm 20mm 15mm; min-height: 297mm; position: relative; }

        /* Header */
        .header { border-bottom: 3px solid {{ $appSettings['primary_color'] ?? '#1a5276' }}; padding-bottom: 12px; margin-bottom: 20px; }
        .header-top { display: flex; justify-content: space-between; align-items: center; }
        .logo-placeholder { width: 80px; height: 80px; border: 2px dashed #ccc; display: flex; align-items: center; justify-content: center; color: #999; font-size: 9pt; }
        .institution-info { text-align: center; flex: 1; padding: 0 20px; }
        .institution-name { font-size: 14pt; font-weight: bold; color: {{ $appSettings['primary_color'] ?? '#1a5276' }}; text-transform: uppercase; }
        .institution-subtitle { font-size: 10pt; color: #555; margin-top: 4px; }
        .ref-box { text-align: right; font-size: 9pt; color: #666; }

        /* Title */
        .doc-title { text-align: center; margin: 20px 0; }
        .doc-title h1 { font-size: 16pt; text-transform: uppercase; color: {{ $appSettings['primary_color'] ?? '#1a5276' }}; letter-spacing: 2px; border: 2px solid {{ $appSettings['primary_color'] ?? '#1a5276' }}; display: inline-block; padding: 8px 30px; }

        /* Content */
        .intro-text { text-align: justify; margin-bottom: 20px; line-height: 1.8; }
        .intro-text strong { font-size: 12pt; }

        /* Info Table */
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table tr td { padding: 8px 10px; border: 1px solid #ddd; }
        .info-table tr td:first-child { background: {{ $appSettings['primary_color'] ?? '#1a5276' }}22; font-weight: bold; width: 35%; }
        .info-table tr:nth-child(even) td { background: #f9f9f9; }
        .info-table tr:nth-child(even) td:first-child { background: {{ $appSettings['primary_color'] ?? '#1a5276' }}22; }

        /* Signature area */
        .signature-section { margin-top: 30px; display: flex; justify-content: space-between; align-items: flex-start; }
        .signature-box { text-align: center; }
        .signature-line { border-top: 1px solid #333; width: 200px; margin: 50px auto 5px; }
        .signature-title { font-size: 10pt; font-weight: bold; }

        /* QR Code */
        .qr-section { position: absolute; bottom: 25mm; right: 20mm; text-align: center; }
        .qr-section img { width: 80px; height: 80px; }
        .qr-label { font-size: 7pt; color: #888; margin-top: 4px; }

        /* Footer */
        .footer { position: absolute; bottom: 8mm; left: 20mm; right: 20mm; border-top: 1px solid #ddd; padding-top: 6px; font-size: 8pt; color: #999; display: flex; justify-content: space-between; }

        .stamp-area { border: 2px dashed #ccc; padding: 30px 20px; text-align: center; color: #ccc; font-size: 10pt; width: 150px; }
    </style>
</head>
<body>
<div class="page">
    <!-- Header -->
    <div class="header">
        <div class="header-top">
            <div>
                @if(isset($appSettings['logo_path']) && $appSettings['logo_path'])
                    {{-- Logo if available --}}
                    <img src="{{ public_path('storage/' . $appSettings['logo_path']) }}" style="max-width:80px;max-height:80px;" alt="Logo">
                @else
                    <div class="logo-placeholder">LOGO</div>
                @endif
            </div>
            <div class="institution-info">
                <div class="institution-name">{{ $appSettings['institution_name'] ?? 'ORGANISATION' }}</div>
                <div class="institution-subtitle">{{ $appSettings['institution_subtitle'] ?? 'Service des Ressources Humaines' }}</div>
                @if(!empty($appSettings['address']))
                <div style="font-size:9pt;color:#777;margin-top:6px;">{{ $appSettings['address'] }}</div>
                @endif
            </div>
            <div class="ref-box">
                <strong>Réf :</strong> {{ $leaveRequest->reference }}<br>
                <strong>Date :</strong> {{ now()->format('d/m/Y') }}<br>
                @if($leaveRequest->generated_at)
                <strong>Généré le :</strong> {{ $leaveRequest->generated_at->format('d/m/Y') }}
                @endif
            </div>
        </div>
    </div>

    <!-- Document Title -->
    <div class="doc-title">
        <h1>Titre de Congé</h1>
    </div>

    <!-- Intro Text -->
    <div class="intro-text">
        <p>Nous soussignés, certifions que :</p>
    </div>

    <!-- Employee Info Table -->
    <table class="info-table">
        <tr>
            <td>Nom et Prénom</td>
            <td><strong>{{ strtoupper($leaveRequest->employee->last_name) }} {{ $leaveRequest->employee->first_name }}</strong></td>
        </tr>
        <tr>
            <td>Matricule</td>
            <td>{{ $leaveRequest->employee->matricule }}</td>
        </tr>
        <tr>
            <td>Fonction / Poste</td>
            <td>{{ $leaveRequest->employee->position }}</td>
        </tr>
        <tr>
            <td>Service / Direction</td>
            <td>{{ $leaveRequest->employee->department->name }}</td>
        </tr>
        <tr>
            <td>Type de Congé</td>
            <td><strong>{{ $leaveRequest->leaveType->name }}</strong></td>
        </tr>
        <tr>
            <td>Période du Congé</td>
            <td>
                Du <strong>{{ $leaveRequest->start_date->format('d/m/Y') }}</strong>
                au <strong>{{ $leaveRequest->end_date->format('d/m/Y') }}</strong>
            </td>
        </tr>
        <tr>
            <td>Durée</td>
            <td><strong>{{ $leaveRequest->working_days }} jours ouvrables</strong></td>
        </tr>
        <tr>
            <td>Date de Reprise</td>
            <td><strong>{{ $leaveRequest->return_date ? $leaveRequest->return_date->format('d/m/Y') : '-' }}</strong></td>
        </tr>
        @if($leaveRequest->reason)
        <tr>
            <td>Motif</td>
            <td>{{ $leaveRequest->reason }}</td>
        </tr>
        @endif
    </table>

    <p style="margin-top:15px;text-align:justify;line-height:1.8;">
        Le présent titre de congé est délivré à l'intéressé(e) pour servir et valoir ce que de droit.
    </p>

    <!-- Signatures -->
    <div class="signature-section" style="margin-top:40px;">
        <div class="signature-box">
            <div class="signature-title">Chef de Service RH</div>
            <div style="color:#999;font-size:9pt;margin-top:4px;">
                {{ $leaveRequest->approvals->where('step','rh_chef')->where('action','approved')->first()?->user->name ?? '' }}
            </div>
            <div class="signature-line"></div>
            <div style="font-size:9pt;color:#666;">Signature & Cachet</div>
        </div>

        <div class="stamp-area">
            Cachet<br>de<br>l'institution
        </div>

        <div class="signature-box">
            <div class="signature-title">Le Directeur Administratif et Financier</div>
            <div style="color:#999;font-size:9pt;margin-top:4px;">
                {{ $leaveRequest->approvals->where('step','daf')->where('action','approved')->first()?->user->name ?? '' }}
            </div>
            <div class="signature-line"></div>
            <div style="font-size:9pt;color:#666;">Signature & Cachet</div>
        </div>
    </div>

    <!-- QR Code -->
    <div class="qr-section">
        <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code">
        <div class="qr-label">Scanner pour vérifier</div>
        <div class="qr-label" style="margin-top:2px;">{{ $leaveRequest->reference }}</div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <span>{{ $appSettings['institution_name'] ?? '' }} — {{ $appSettings['address'] ?? '' }}</span>
        <span>{{ $appSettings['footer_text'] ?? 'Document officiel - Ne pas modifier' }}</span>
    </div>
</div>
</body>
</html>
