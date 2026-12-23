<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminHospitalController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($validated['q'] ?? '');

        $hospitals = Hospital::with('availableVaccineStocks.vaccine')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');

                    if (ctype_digit($search)) {
                        $query->orWhere('id', (int) $search);
                    }
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hospitals.index', compact('hospitals', 'search'));
    }

    public function create(): View
    {
        return view('admin.hospitals.form', [
            'hospital' => new Hospital(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $hospital = Hospital::create($this->hospitalAttributes($data));

            User::create([
                'name' => $data['contact_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_HOSPITAL,
                'hospital_id' => $hospital->id,
            ]);
        });

        return redirect()
            ->route('admin.hospitals.index')
            ->with('success', 'Hospital and login account created.');
    }

    public function edit(Hospital $hospital): View
    {
        $hospital->load('user');

        return view('admin.hospitals.form', compact('hospital'));
    }

    public function update(Request $request, Hospital $hospital): RedirectResponse
    {
        $hospital->load('user');
        $data = $request->validate($this->rules($hospital, !$hospital->user));

        DB::transaction(function () use ($data, $hospital) {
            $hospital->update($this->hospitalAttributes($data));

            $account = $hospital->user ?? new User();
            $account->name = $data['contact_name'];
            $account->email = $data['email'];
            $account->role = User::ROLE_HOSPITAL;
            $account->hospital_id = $hospital->id;

            if (!empty($data['password'])) {
                $account->password = Hash::make($data['password']);
            }

            $account->save();
        });

        return redirect()
            ->route('admin.hospitals.index')
            ->with('success', 'Hospital details updated.');
    }

    public function activate(Hospital $hospital): RedirectResponse
    {
        $hospital->update(['status' => 'active']);

        return back()->with('success', 'Hospital activated.');
    }

    public function deactivate(Hospital $hospital): RedirectResponse
    {
        $hospital->update(['status' => 'inactive']);

        return back()->with('success', 'Hospital deactivated.');
    }

    public function destroy(Hospital $hospital): RedirectResponse
    {
        $account = $hospital->user;

        DB::transaction(function () use ($hospital, $account) {
            $account?->delete();
            $hospital->delete();
        });

        return redirect()
            ->route('admin.hospitals.index')
            ->with('success', 'Hospital, login account, and associated requests, appointments, and stock were permanently deleted.');
    }

    private function rules(?Hospital $hospital = null, bool $passwordRequired = true): array
    {
        $emailRule = Rule::unique('users', 'email');

        if ($hospital?->user) {
            $emailRule->ignore($hospital->user->id);
        }

        return [
            'hospital_name' => ['required', 'string', 'max:255'],
            'facility_type' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'phone' => ['required', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'registration_number' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_role' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'cost' => ['nullable', 'in:free,subsidized,paid,mixed'],
            'hours' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'password' => [
                $passwordRequired ? 'required' : 'nullable',
                'string',
                Password::min(8),
                'confirmed',
            ],
        ];
    }

    private function hospitalAttributes(array $data): array
    {
        return [
            'name' => $data['hospital_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'facility_type' => $data['facility_type'],
            'district' => $data['district'],
            'website' => $data['website'] ?? null,
            'registration_number' => $data['registration_number'] ?? null,
            'contact_person' => $data['contact_name'],
            'contact_designation' => $data['contact_role'] ?? null,
            'cost_model' => $data['cost'] ?? null,
            'service_hours' => $data['hours'] ?? null,
            'notes' => $data['message'] ?? null,
        ];
    }
}