<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class UpcomingAppointmentReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Appointment $appointment
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $this->appointment->loadMissing(['child', 'hospital', 'vaccine']);

        $childName = $this->appointment->child?->name ?? 'your child';
        $hospitalName = $this->appointment->hospital?->name ?? 'the hospital';
        $vaccineName = $this->appointment->vaccine?->name ?? 'the vaccine';
        $appointmentDate = $this->appointment->appointment_date->format('j M Y');
        $childId = $this->appointment->child_id;

        return [
            'title' => 'Upcoming vaccination appointment',
            'message' => "Reminder: {$childName} has a {$vaccineName} appointment at {$hospitalName} on {$appointmentDate} at {$this->appointment->appointment_time}, in three days.",
            'appointment_id' => $this->appointment->id,
            'url' => route('parent.schedule') . '#child-' . Str::slug($childName . '-' . $childId),
        ];
    }
}