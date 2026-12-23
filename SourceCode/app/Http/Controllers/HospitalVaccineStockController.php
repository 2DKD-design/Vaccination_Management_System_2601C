<?php

namespace App\Http\Controllers;

use App\Models\HospitalVaccineStock;
use App\Models\Vaccine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HospitalVaccineStockController extends Controller
{
    public function index(Request $request): View
    {
        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a hospital.');

        return view('hospital.vaccine-stock', [
            'stocks' => HospitalVaccineStock::with('vaccine')
                ->where('hospital_id', $hospitalId)
                ->orderBy('vaccine_id')
                ->get(),
            'vaccines' => Vaccine::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $hospitalId = $request->user()->hospital_id;
        abort_unless($hospitalId, 403, 'Hospital account is not linked to a hospital.');

        $data = $request->validate([
            'vaccine_id' => ['required', 'exists:vaccines,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($data, $hospitalId) {
            $stock = HospitalVaccineStock::where('hospital_id', $hospitalId)
                ->where('vaccine_id', $data['vaccine_id'])
                ->lockForUpdate()
                ->first();

            if ($stock) {
                abort_if(
                    $data['quantity'] < $stock->doses_used,
                    422,
                    'Total quantity cannot be less than doses already used.'
                );

                $stock->update([
                    'quantity' => $data['quantity'],
                    'expiration_date' => $data['expiration_date'] ?? null,
                ]);

                return;
            }

            HospitalVaccineStock::create([
                'hospital_id' => $hospitalId,
                'vaccine_id' => $data['vaccine_id'],
                'quantity' => $data['quantity'],
                'expiration_date' => $data['expiration_date'] ?? null,
            ]);
        });

        return redirect()
            ->route('hospital.vaccine-stock')
            ->with('status', 'Vaccine stock saved.');
    }
}
