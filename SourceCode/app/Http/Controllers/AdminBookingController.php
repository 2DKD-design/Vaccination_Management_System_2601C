<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\ParentProfile;
use App\Models\Vaccine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminBookingController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('child.parentProfile.user', 'hospital', 'vaccine')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10);

        return view('admin.bookings.booking-details', compact('appointments'));
    }

    public function create()
    {
        return $this->form(new Appointment);
    }

    public function edit(Appointment $appointment)
    {
        return $this->form($appointment);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->bookingRules() + [
            'parent_profile_id' => ['required', 'exists:parent_profiles,id'],
            'child_id' => ['nullable', Rule::exists('children', 'id')
                ->where('parent_profile_id', $request->input('parent_profile_id'))],
            'child_name' => ['required_without:child_id', 'nullable', 'string', 'max:255'],
            'child_date_of_birth' => ['required_without:child_id', 'nullable', 'date', 'before_or_equal:today'],
            'child_gender' => ['required_without:child_id', 'nullable', 'in:male,female'],
            'child_medical_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data) {
            $childId = $data['child_id'] ?? Child::create([
                'parent_profile_id' => $data['parent_profile_id'],
                'name' => $data['child_name'],
                'date_of_birth' => $data['child_date_of_birth'],
                'gender' => $data['child_gender'],
                'medical_notes' => $data['child_medical_notes'] ?? null,
            ])->id;

            Appointment::create([
                'child_id' => $childId,
                'hospital_id' => $data['hospital_id'],
                'vaccine_id' => $data['vaccine_id'],
                'appointment_date' => $data['appointment_date'],
                'appointment_time' => $data['appointment_time'],
            ]);
        });

        return redirect()->route('admin.bookings.index')->with('success', 'Booking created.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $appointment->update($request->validate($this->bookingRules($appointment)));

        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return back()->with('success', 'Booking deleted.');
    }

    private function form(Appointment $appointment)
    {
        return view('admin.bookings.new-booking', [
            'appointment' => $appointment,
            'parents' => ParentProfile::with('user')->get(),
            'children' => Child::orderBy('name')->get(),
            'hospitals' => Hospital::orderBy('name')->get(),
            'vaccines' => Vaccine::orderBy('name')->get(),
        ]);
    }

    private function bookingRules(?Appointment $appointment = null): array
    {
        $date = ['required', 'date'];

        // An old booking can keep its date; a new date can't be in the past
        if (request('appointment_date') !== $appointment?->appointment_date?->format('Y-m-d')) {
            $date[] = 'after_or_equal:today';
        }

        return [
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'vaccine_id' => ['required', 'exists:vaccines,id'],
            'appointment_date' => $date,
            'appointment_time' => ['required', 'date_format:H:i'],
        ];
    }
}
