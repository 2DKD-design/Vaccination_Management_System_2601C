<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Notifications\UpcomingAppointmentReminderNotification;
use Illuminate\Console\Command;

class SendUpcomingAppointmentReminders extends Command
{
    protected $signature = 'app:send-upcoming-appointment-reminders';

    protected $description = 'Send in-app reminders for appointments scheduled in three days';

    public function handle(): int
    {
        $reminderDate = today()->addDays(3)->toDateString();

        $appointments = Appointment::query()
            ->where('status', 'scheduled')
            ->whereDate('appointment_date', $reminderDate)
            ->with('child.parentProfile.user')
            ->get();

        $sent = 0;

        foreach ($appointments as $appointment) {
            $parent = $appointment->child?->parentProfile?->user;

            if (! $parent) {
                $this->warn("Could not find a parent for appointment {$appointment->id}.");
                continue;
            }

            $alreadySent = $parent->notifications()
                ->where('type', UpcomingAppointmentReminderNotification::class)
                ->where('data->appointment_id', $appointment->id)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $parent->notify(new UpcomingAppointmentReminderNotification($appointment));
            $sent++;
        }

        $this->info("Sent {$sent} appointment reminder(s).");

        return self::SUCCESS;
    }
}