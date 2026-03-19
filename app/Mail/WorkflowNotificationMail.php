<?php

namespace App\Mail;

use App\Models\AppSetting;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WorkflowNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public LeaveRequest $leaveRequest,
        public string $type,
        public ?User $recipient = null,
        public ?string $comment = null
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->type) {
            'pending_chef' => 'Demande de congé en attente de validation',
            'pending_rh_chef' => 'Demande de congé approuvée - En attente Chef RH',
            'pending_daf' => 'Demande de congé approuvée - En attente validation DAF',
            'final_approved' => 'Demande de congé approuvée - Titre disponible',
            'employee_approved' => 'Votre congé a été approuvé',
            'rejected' => 'Demande de congé rejetée',
            'employee_rejected' => 'Votre demande de congé a été rejetée',
            'returned' => 'Demande de congé retournée pour correction',
            default => 'Notification - Demande de congé',
        };

        $senderName = AppSetting::get('email_from_name', config('mail.from.name'));
        $senderEmail = AppSetting::get('email_from_address', config('mail.from.address'));

        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address($senderEmail, $senderName),
            subject: $subject . ' - Réf: ' . $this->leaveRequest->reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.workflow-notification',
        );
    }
}
