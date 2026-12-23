<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreHospitalRegistrationRequest;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class HospitalRegistrationController extends Controller
{
    public function create(): View
    {
        return view('website.hospitals');
    }

    public function store(StoreHospitalRegistrationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $hospital = Hospital::create([
                'name' => $validated['hospital_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'facility_type' => $validated['facility_type'],
                'district' => $validated['district'],
                'website' => $validated['website'] ?? null,
                'registration_number' => $validated['registration_number'] ?? null,
                'contact_person' => $validated['name'],
                'contact_designation' => $validated['contact_role'] ?? null,
                'cost_model' => $validated['cost'] ?? null,
                'service_hours' => $validated['hours'] ?? null,
                'notes' => $validated['message'] ?? null,
                'status' => 'active',
            ]);

            return User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_HOSPITAL,
                'hospital_id' => $hospital->id,
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('hospital.dashboard');
    }
}
