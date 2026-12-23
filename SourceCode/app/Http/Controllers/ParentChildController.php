<?php

namespace App\Http\Controllers;

use App\Models\Child;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\AppointmentRequest;
use Illuminate\Support\Facades\DB;

class ParentChildController extends Controller
{
    public function edit(Request $request, Child $child): View
    {
        $parentProfile = $request->user()->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $child = $parentProfile->children()->findOrFail($child->id);

        return view('parents.children.edit', compact('child'));
    }

    public function update(Request $request, Child $child): RedirectResponse
    {
        $parentProfile = $request->user()->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        $child = $parentProfile->children()->findOrFail($child->id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', 'in:male,female'],
            'blood_group' => ['nullable', 'string', 'max:20'],
            'birth_weight' => ['nullable', 'numeric', 'min:0', 'max:999.9'],
            'place_of_birth' => ['nullable', 'string', 'max:255'],
            'medical_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $child->update($data);

        return redirect()
            ->route('parent.schedule')
            ->with('status', 'Child profile updated.');
    }

    public function destroy(Request $request, Child $child): RedirectResponse
    {
        $parentProfile = $request->user()->parentProfile;
        abort_unless($parentProfile, 403, 'Parent profile not found.');

        DB::transaction(function () use ($parentProfile, $child) {
            $child = $parentProfile->children()
                ->lockForUpdate()
                ->findOrFail($child->id);

            AppointmentRequest::where('parent_profile_id', $parentProfile->id)
                ->where('child_id', $child->id)
                ->delete();

            $child->delete();
        });

        return redirect()
            ->route('parent.schedule')
            ->with('status', 'Child and associated records permanently removed.');
    }
}