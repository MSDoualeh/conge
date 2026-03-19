<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f6fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        .header { background: #1a5276; color: #fff; padding: 25px 30px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0 0; opacity: .8; font-size: 13px; }
        .status-banner { padding: 15px 30px; font-weight: bold; font-size: 14px; text-align: center; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-approved { background: #d1e7dd; color: #0f5132; }
        .status-rejected { background: #f8d7da; color: #842029; }
        .status-returned { background: #cff4fc; color: #055160; }
        .content { padding: 25px 30px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .info-table tr td { padding: 9px 12px; border: 1px solid #e5e7eb; font-size: 13px; }
        .info-table tr td:first-child { background: #f8f9fa; font-weight: bold; width: 40%; color: #555; }
        .btn { display: inline-block; background: #1a5276; color: #fff !important; padding: 12px 28px; text-decoration: none; border-radius: 6px; font-size: 14px; margin-top: 15px; }
        .footer { background: #f8f9fa; padding: 15px 30px; text-align: center; font-size: 11px; color: #aaa; border-top: 1px solid #eee; }
        .comment-box { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 15px; margin: 15px 0; border-radius: 0 6px 6px 0; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Système de Gestion des Congés</h2>
        <p>Notification automatique — {{ \App\Models\AppSetting::get('institution_name', 'Organisation') }}</p>
    </div>

    @php
        $statusClass = match($type) {
            'pending_chef', 'pending_rh_chef', 'pending_daf' => 'status-pending',
            'final_approved', 'employee_approved' => 'status-approved',
            'rejected', 'employee_rejected' => 'status-rejected',
            'returned' => 'status-returned',
            default => 'status-pending',
        };
        $statusText = match($type) {
            'pending_chef' => '⏳ Demande en attente de votre validation',
            'pending_rh_chef' => '⏳ Demande approuvée — En attente validation Chef RH',
            'pending_daf' => '⏳ Demande approuvée — En attente validation DAF',
            'final_approved' => '✅ Demande approuvée — Titre disponible',
            'employee_approved' => '✅ Votre demande de congé a été approuvée',
            'rejected' => '❌ Demande rejetée',
            'employee_rejected' => '❌ Votre demande de congé a été rejetée',
            'returned' => '↩️ Demande retournée pour correction',
            default => 'Notification',
        };
    @endphp

    <div class="status-banner {{ $statusClass }}">
        {{ $statusText }}
    </div>

    <div class="content">
        @if($recipient)
        <p>Bonjour <strong>{{ $recipient->name }}</strong>,</p>
        @else
        <p>Bonjour,</p>
        @endif

        <p>Voici les informations concernant la demande de congé :</p>

        <table class="info-table">
            <tr>
                <td>Référence</td>
                <td><strong>{{ $leaveRequest->reference }}</strong></td>
            </tr>
            <tr>
                <td>Employé</td>
                <td>{{ $leaveRequest->employee->full_name }}</td>
            </tr>
            <tr>
                <td>Service / Direction</td>
                <td>{{ $leaveRequest->employee->department->name }}</td>
            </tr>
            <tr>
                <td>Type de congé</td>
                <td>{{ $leaveRequest->leaveType->name }}</td>
            </tr>
            <tr>
                <td>Période</td>
                <td>Du {{ $leaveRequest->start_date->format('d/m/Y') }} au {{ $leaveRequest->end_date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td>Durée</td>
                <td><strong>{{ $leaveRequest->working_days }} jours ouvrables</strong></td>
            </tr>
            <tr>
                <td>Statut actuel</td>
                <td>{{ $leaveRequest->status_label }}</td>
            </tr>
        </table>

        @if($comment)
        <div class="comment-box">
            <strong>Commentaire :</strong><br>
            {{ $comment }}
        </div>
        @endif

        @if(in_array($type, ['pending_chef', 'pending_rh_chef', 'pending_daf']))
        <p><strong>Action requise :</strong> Veuillez vous connecter pour traiter cette demande.</p>
        @elseif(in_array($type, ['final_approved']))
        <p>Le titre de congé peut maintenant être généré et imprimé depuis l'application.</p>
        @elseif($type === 'employee_approved')
        <p>Votre titre de congé a été approuvé et sera bientôt disponible pour consultation.</p>
        @endif

        <a href="{{ url('/leave-requests/' . $leaveRequest->id) }}" class="btn">
            Voir la demande →
        </a>
    </div>

    <div class="footer">
        <p>Cet email a été envoyé automatiquement par le système de gestion des congés.<br>
        Ne pas répondre à cet email. Pour toute question, contactez le service RH.</p>
        <p>{{ \App\Models\AppSetting::get('institution_name') }} — {{ \App\Models\AppSetting::get('email', '') }}</p>
    </div>
</div>
</body>
</html>
