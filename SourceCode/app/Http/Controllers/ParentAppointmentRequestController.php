<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Child;
use App\Models\Hospital;
use App\Models\Vaccine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParentAppointmentRequestController extends Controller
{
    public function index(Request $request): View
    {
        $parentProfile = $request->user()->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $requests = AppointmentRequest::with(['hospital', 'vaccine', 'child'])
            ->where('parent_profile_id', $parentProfile->id)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('parents.appointment-requests.index', compact('requests'));
    }
    
    public function create(Request $request): View
    {
        $parentProfile = $request->user()?->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $hospitalId = $request->query('hospital');
        abort_unless($hospitalId, 404, 'Please choose a hospital first.');

        $hospital = Hospital::where('status', 'active')->findOrFail($hospitalId);

        return view('parents.appointment-requests.create', [
            'children' => Child::where('parent_profile_id', $parentProfile->id)
                ->orderBy('name')
                ->get(),
            'hospital' => $hospital,
            'vaccines' => Vaccine::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $parentProfile = $request->user()?->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $data = $request->validate([
            'child_id' => [
                'nullable',
                Rule::exists('children', 'id')
                    ->where('parent_profile_id', $parentProfile->id),
            ],
            'child_name' => ['required_without:child_id', 'nullable', 'string', 'max:255'],
            'child_date_of_birth' => ['required_without:child_id', 'nullable', 'date', 'before_or_equal:today'],
            'child_gender' => ['required_without:child_id', 'nullable', 'in:male,female'],
            'child_blood_group' => ['nullable', 'string', 'max:20'],
            'child_birth_weight' => ['nullable', 'numeric', 'min:0', 'max:999.9'],
            'child_place_of_birth' => ['nullable', 'string', 'max:255'],
            'child_medical_notes' => ['nullable', 'string', 'max:2000'],
            'hospital_id' => [
                'required',
                Rule::exists('hospitals', 'id')->where('status', 'active'),
            ],
            'vaccine_id' => ['required', 'exists:vaccines,id'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
        ]);

        AppointmentRequest::create([
            'parent_profile_id' => $parentProfile->id,
            'hospital_id' => $data['hospital_id'],
            'vaccine_id' => $data['vaccine_id'],
            'child_id' => $data['child_id'] ?? null,
            'child_name' => $data['child_name'] ?? null,
            'child_date_of_birth' => $data['child_date_of_birth'] ?? null,
            'child_gender' => $data['child_gender'] ?? null,
            'child_blood_group' => $data['child_blood_group'] ?? null,
            'child_birth_weight' => $data['child_birth_weight'] ?? null,
            'child_place_of_birth' => $data['child_place_of_birth'] ?? null,
            'child_medical_notes' => $data['child_medical_notes'] ?? null,
            'preferred_date' => $data['preferred_date'],
            'preferred_time' => $data['preferred_time'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('parent.appointment-requests.create', ['hospital' => $data['hospital_id']])
            ->with('status', 'Your request was sent to the admin for approval.');
    }
}
