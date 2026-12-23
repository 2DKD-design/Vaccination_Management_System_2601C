<?php

namespace Database\Seeders;

use App\Models\Child;
use App\Models\Hospital;
use App\Models\ParentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\Vaccine;
use App\Models\HospitalVaccineStock;
use App\Models\VaccinationRecord;

class DemoWorkflowSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo data can only be seeded in local or testing environments.');
        }

        $this->call(VaccineSeeder::class);

        $parentEmail = 'demo-parent@example.test';
        $parentUser = User::updateOrCreate(
            ['email' => $parentEmail],
            User::factory()->raw([
                'name' => 'Demo Parent',
                'email' => $parentEmail,
                'role' => User::ROLE_PARENT,
                'hospital_id' => null,
            ])
        );

        $parentProfile = ParentProfile::updateOrCreate(
            ['user_id' => $parentUser->id],
            ParentProfile::factory()->raw([
                'user_id' => $parentUser->id,
                'phone' => '03001234567',
                'address' => 'Demo Street, Karachi',
                'district' => 'East',
            ])
        );

        $hospitalEmail = 'demo-hospital@example.test';
        $hospital = Hospital::updateOrCreate(
            ['name' => 'Demo Community Hospital'],
            Hospital::factory()->raw([
                'name' => 'Demo Community Hospital',
                'email' => $hospitalEmail,
                'status' => 'active',
            ])
        );

        User::updateOrCreate(
            ['email' => $hospitalEmail],
            User::factory()->raw([
                'name' => 'Demo Hospital Account',
                'email' => $hospitalEmail,
                'role' => User::ROLE_HOSPITAL,
                'hospital_id' => $hospital->id,
            ])
        );

        $child = Child::updateOrCreate(
            [
                'parent_profile_id' => $parentProfile->id,
                'name' => 'Demo Child',
            ],
            Child::factory()->raw([
                'parent_profile_id' => $parentProfile->id,
                'name' => 'Demo Child',
                'date_of_birth' => today()->subYears(2)->toDateString(),
            ])
        );

        $bcg = Vaccine::where('name', 'BCG')->firstOrFail();
        $opv = Vaccine::where('name', 'OPV')->firstOrFail();

        $upcomingDate = today()->addDays(7)->toDateString();
        $upcomingRequest = AppointmentRequest::updateOrCreate(
            [
                'parent_profile_id' => $parentProfile->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'vaccine_id' => $bcg->id,
            ],
            AppointmentRequest::factory()->raw([
                'parent_profile_id' => $parentProfile->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'child_name' => $child->name,
                'child_date_of_birth' => $child->date_of_birth->toDateString(),
                'child_gender' => $child->gender,
                'vaccine_id' => $bcg->id,
                'preferred_date' => $upcomingDate,
                'preferred_time' => '10:00',
                'status' => 'approved',
            ])
        );

        Appointment::updateOrCreate(
            ['appointment_request_id' => $upcomingRequest->id],
            Appointment::factory()->raw([
                'appointment_request_id' => $upcomingRequest->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'vaccine_id' => $bcg->id,
                'appointment_date' => $upcomingDate,
                'appointment_time' => '10:00',
                'status' => 'scheduled',
            ])
        );

        $completedDate = today()->subDays(30)->toDateString();
        $completedRequest = AppointmentRequest::updateOrCreate(
            [
                'parent_profile_id' => $parentProfile->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'vaccine_id' => $opv->id,
            ],
            AppointmentRequest::factory()->raw([
                'parent_profile_id' => $parentProfile->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'child_name' => $child->name,
                'child_date_of_birth' => $child->date_of_birth->toDateString(),
                'child_gender' => $child->gender,
                'vaccine_id' => $opv->id,
                'preferred_date' => $completedDate,
                'preferred_time' => '09:30',
                'status' => 'approved',
            ])
        );

        $completedAppointment = Appointment::updateOrCreate(
            ['appointment_request_id' => $completedRequest->id],
            Appointment::factory()->completed()->raw([
                'appointment_request_id' => $completedRequest->id,
                'hospital_id' => $hospital->id,
                'child_id' => $child->id,
                'vaccine_id' => $opv->id,
                'appointment_date' => $completedDate,
                'appointment_time' => '09:30',
                'status' => 'completed',
            ])
        );
        
        VaccinationRecord::updateOrCreate(
            ['appointment_id' => $completedAppointment->id],
            VaccinationRecord::factory()->raw([
                'child_id' => $child->id,
                'vaccine_id' => $opv->id,
                'hospital_id' => $hospital->id,
                'appointment_id' => $completedAppointment->id,
                'status' => 'recorded',
                'recorded_on' => $completedDate,
                'note' => null,
            ])
        );

        $stock = HospitalVaccineStock::updateOrCreate(
            [
                'hospital_id' => $hospital->id,
                'vaccine_id' => $bcg->id,
            ],
            HospitalVaccineStock::factory()->raw([
                'hospital_id' => $hospital->id,
                'vaccine_id' => $bcg->id,
                'quantity' => 20,
                'expiration_date' => today()->addYear()->toDateString(),
            ])
        );

        $stock->doses_used = 1;
        $stock->save();
    }
}