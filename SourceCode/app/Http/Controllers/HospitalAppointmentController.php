<?php

namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Models\HospitalVaccineStock;
use App\Models\VaccinationRecord;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;


class HospitalAppointmentController extends Controller
{
    public function recordVaccination(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'recorded_on' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a hospital.');

        DB::transaction(function () use ($appointment, $hospitalId, $data) {
            $booking = Appointment::where('hospital_id', $hospitalId)
                ->lockForUpdate()
                ->findOrFail($appointment->id);

            abort_if($booking->status !== 'scheduled', 409, 'This appointment has already been completed.');

            $stock = HospitalVaccineStock::where('hospital_id', $hospitalId)
                ->where('vaccine_id', $booking->vaccine_id)
                ->lockForUpdate()
                ->first();

            abort_if(!$stock, 409, 'No stock record exists for this vaccine.');
            abort_if($stock->quantity <= $stock->doses_used, 409, 'No doses remain in stock.');
            abort_if(
                $stock->expiration_date && $stock->expiration_date < now()->toDateString(),
                409,
                'The available stock has expired.'
            );

            VaccinationRecord::create([
                'child_id' => $booking->child_id,
                'vaccine_id' => $booking->vaccine_id,
                'hospital_id' => $hospitalId,
                'appointment_id' => $booking->id,
                'status' => 'recorded',
                'recorded_on' => $data['recorded_on'],
                'note' => $data['note'] ?? null,
            ]);

            $stock->increment('doses_used');
            $booking->update(['status' => 'completed']);
        });

        return back()->with('status', 'Vaccination recorded and appointment completed.');
    }
}
