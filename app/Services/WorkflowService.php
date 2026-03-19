<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\LeaveApproval;
use App\Models\User;
use App\Mail\WorkflowNotificationMail;
use Illuminate\Support\Facades\Mail;

class WorkflowService
{
    public function processAction(LeaveRequest $leaveRequest, User $user, string $action, ?string $comment = null): void
    {
        $step = $leaveRequest->current_step;

        // Record approval history
        LeaveApproval::create([
            'leave_request_id' => $leaveRequest->id,
            'user_id' => $user->id,
            'step' => $step,
            'action' => $action,
            'comment' => $comment,
            'acted_at' => now(),
        ]);

        // Update leave request status
        $newStatus = $this->getNewStatus($step, $action);
        $nextStep = $this->getNextStep($step, $action);

        $leaveRequest->update([
            'status' => $newStatus,
            'current_step' => $nextStep ?? $step,
        ]);

        // Send email notifications
        $this->sendNotifications($leaveRequest->fresh(), $action, $comment);
    }

    private function getNewStatus(string $step, string $action): string
    {
        return match (true) {
            $step === 'chef' && $action === 'approved' => 'chef_approved',
            $step === 'chef' && $action === 'rejected' => 'chef_rejected',
            $step === 'chef' && $action === 'returned' => 'chef_returned',
            $step === 'rh_chef' && $action === 'approved' => 'rh_chef_approved',
            $step === 'rh_chef' && $action === 'rejected' => 'rh_chef_rejected',
            $step === 'rh_chef' && $action === 'returned' => 'rh_chef_returned',
            $step === 'daf' && $action === 'approved' => 'daf_approved',
            $step === 'daf' && $action === 'rejected' => 'daf_rejected',
            default => 'pending',
        };
    }

    private function getNextStep(string $step, string $action): ?string
    {
        if ($action !== 'approved') {
            return null; // No next step for rejections/returns
        }

        return match ($step) {
            'chef' => 'rh_chef',
            'rh_chef' => 'daf',
            'daf' => null,
            default => null,
        };
    }

    private function sendNotifications(LeaveRequest $leaveRequest, string $action, ?string $comment): void
    {
        try {
            $step = $leaveRequest->current_step;
            $status = $leaveRequest->status;

            // Get RH users for notifications
            $rhUsers = User::role(['admin_rh', 'agent_rh'])->get();
            $dafUsers = User::role('daf')->get();
            $chefRhUsers = User::role('chef_rh')->get();

            if ($action === 'approved') {
                // After chef approves -> notify chef_rh
                if ($status === 'chef_approved') {
                    foreach ($chefRhUsers as $rhChef) {
                        Mail::to($rhChef->email)->queue(
                            new WorkflowNotificationMail($leaveRequest, 'pending_rh_chef', $rhChef)
                        );
                    }
                }
                // After chef_rh approves -> notify DAF
                elseif ($status === 'rh_chef_approved') {
                    foreach ($dafUsers as $daf) {
                        Mail::to($daf->email)->queue(
                            new WorkflowNotificationMail($leaveRequest, 'pending_daf', $daf)
                        );
                    }
                }
                // After DAF approves -> notify RH and employee
                elseif ($status === 'daf_approved') {
                    foreach ($rhUsers as $rh) {
                        Mail::to($rh->email)->queue(
                            new WorkflowNotificationMail($leaveRequest, 'final_approved', $rh)
                        );
                    }
                    // Notify employee if they have an email
                    $employee = $leaveRequest->employee;
                    if ($employee && $employee->email) {
                        Mail::to($employee->email)->queue(
                            new WorkflowNotificationMail($leaveRequest, 'employee_approved', null)
                        );
                    }
                }
            } elseif (in_array($action, ['rejected', 'returned'])) {
                // Notify RH about rejection/return
                foreach ($rhUsers as $rh) {
                    Mail::to($rh->email)->queue(
                        new WorkflowNotificationMail($leaveRequest, $action, $rh, $comment)
                    );
                }
                // Notify employee about rejection
                if ($action === 'rejected') {
                    $employee = $leaveRequest->employee;
                    if ($employee && $employee->email) {
                        Mail::to($employee->email)->queue(
                            new WorkflowNotificationMail($leaveRequest, 'employee_rejected', null, $comment)
                        );
                    }
                }
            }

            // On submission, notify the assigned chef
            if ($leaveRequest->chef && $status === 'pending') {
                Mail::to($leaveRequest->chef->email)->queue(
                    new WorkflowNotificationMail($leaveRequest, 'pending_chef', $leaveRequest->chef)
                );
            }
        } catch (\Exception $e) {
            // Log but don't fail the workflow
            logger()->error('Email notification failed: ' . $e->getMessage());
        }
    }

    public function notifyChefOnSubmission(LeaveRequest $leaveRequest): void
    {
        try {
            if ($leaveRequest->chef) {
                Mail::to($leaveRequest->chef->email)->queue(
                    new WorkflowNotificationMail($leaveRequest, 'pending_chef', $leaveRequest->chef)
                );
            }
        } catch (\Exception $e) {
            logger()->error('Email notification failed: ' . $e->getMessage());
        }
    }
}
