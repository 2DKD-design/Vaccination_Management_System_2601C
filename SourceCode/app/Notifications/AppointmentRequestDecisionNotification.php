<?php

namespace App\Notifications;

use App\Models\AppointmentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AppointmentRequestDecisionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public AppointmentRequest $appointmentRequest
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $this->appointmentRequest->loadMissing(['child', 'hospital', 'vaccine']);

        $childName = $this->appointmentRequest->child?->name
            ?? $this->appointmentRequest->child_name
            ?? 'your child';

        $hospitalName = $this->appointmentRequest->hospital?->name
            ?? 'the hospital';

        $vaccineName = $this->appointmentRequest->vaccine?->name
            ?? 'the requested vaccine';

        $approved = $this->appointmentRequest->status === 'approved';

        $message = "Your appointment request for {$childName} ({$vaccineName}) at {$hospitalName} was "
            . ($approved ? 'approved.' : 'denied.');

        if (!$approved && $this->appointmentRequest->decision_note) {
            $message .= ' Reason: ' . $this->appointmentRequest->decision_note;
        }

        return [
            'title' => $approved ? 'Appointment request approved' : 'Appointment request denied',
            'message' => $message,
            'request_id' => $this->appointmentRequest->id,
            'status' => $this->appointmentRequest->status,
            'url' => route('parent.appointment-requests.index'),
        ];
    }
}