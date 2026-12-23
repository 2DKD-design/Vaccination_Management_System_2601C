<?php

namespace App\Models;

use App\Models\Appointment;
use App\Models\ParentProfile;
use App\Models\VaccinationRecord;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = ['date_of_birth' => 'date'];

    public function parentProfile()
    {
        return $this->belongsTo(ParentProfile::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function vaccinationRecords()
    {
        return $this->hasMany(VaccinationRecord::class);
    }
}
