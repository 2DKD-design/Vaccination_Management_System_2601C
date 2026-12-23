<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParentProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $parentProfile = $request->user()->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        return view('parents.profile', compact('parentProfile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $parentProfile = $user->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'district' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $user, $parentProfile, $data) {
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->save();

            $parentProfile->phone = $data['phone'];
            $parentProfile->district = $data['district'] ?? null;
            $parentProfile->address = $data['address'];
            $parentProfile->pref_sms = $request->boolean('pref_sms');
            $parentProfile->pref_email = $request->boolean('pref_email');
            $parentProfile->pref_whatsapp = $request->boolean('pref_whatsapp');
            $parentProfile->save();
        });

        return redirect()
            ->route('parent.profile')
            ->with('status', 'Your profile has been updated.');
    }
}