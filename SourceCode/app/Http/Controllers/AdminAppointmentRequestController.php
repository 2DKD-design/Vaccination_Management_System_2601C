<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Child;
use App\Notifications\AppointmentRequestDecisionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminAppointmentRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.review-requests', [
            'requests' => AppointmentRequest::with(['parentProfile.user', 'hospital', 'vaccine', 'child'])
                ->latest('id')
                ->paginate(10),
            'counts' => AppointmentRequest::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function approve(Request $request, AppointmentRequest $appointmentRequest): RedirectResponse
    {
        DB::transaction(function () use ($request, $appointmentRequest) {
            // Lock the row so a double click cannot approve it twice
            $item = AppointmentRequest::lockForUpdate()->findOrFail($appointmentRequest->id);
            abort_if($item->status !== 'pending', 409, 'This request has already been reviewed.');

            $childId = $item->child_id ?? Child::create([
                'parent_profile_id' => $item->parent_profile_id,
                'name' => $item->child_name,
                'date_of_birth' => $item->child_date_of_birth,
                'gender' => $item->child_gender,
                'blood_group' => $item->child_blood_group,
                'birth_weight' => $item->child_birth_weight,
                'place_of_birth' => $item->child_place_of_birth,
                'medical_notes' => $item->child_medical_notes,
            ])->id;

            Appointment::create([
                'appointment_request_id' => $item->id,
                'hospital_id' => $item->hospital_id,
                'child_id' => $childId,
                'vaccine_id' => $item->vaccine_id,
                'appointment_date' => $item->preferred_date,
                'appointment_time' => $item->preferred_time,
            ]);

            $item->update([
                'child_id' => $childId,
                'status' => 'approved',
                'decided_by' => $request->user()->id,
                'decided_at' => now(),
            ]);
        });

        $appointmentRequest->refresh()->load('parentProfile.user');
        $appointmentRequest->parentProfile->user->notify(
            new AppointmentRequestDecisionNotification($appointmentRequest)
        );

        return back()->with('status', 'Request approved and appointment booked.');
    }

    public function deny(Request $request, AppointmentRequest $appointmentRequest): RedirectResponse
    {
        $validated = $request->validate([
            'decision_note' => ['required', 'string', 'max:255'],
        ]);

        $updated = AppointmentRequest::whereKey($appointmentRequest->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'denied',
                'decision_note' => $validated['decision_note'],
                'decided_by' => $request->user()->id,
                'decided_at' => now(),
            ]);

        abort_if($updated === 0, 409, 'This request has already been reviewed.');

        $appointmentRequest->refresh()->load('parentProfile.user');
        $appointmentRequest->parentProfile->user->notify(
            new AppointmentRequestDecisionNotification($appointmentRequest)
        );

        return back()->with('status', 'Request denied.');
    }
}
