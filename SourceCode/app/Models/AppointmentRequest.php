<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppointmentRequest extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = [
        'preferred_date' => 'date',
        'child_date_of_birth' => 'date',
        'last_dose_date' => 'date',
        'decided_at' => 'datetime',
    ];

    public function parentProfile() { return $this->belongsTo(ParentProfile::class); }
    public function hospital() { return $this->belongsTo(Hospital::class); }
    public function vaccine() { return $this->belongsTo(Vaccine::class); }
    public function child() { return $this->belongsTo(Child::class); }
    public function appointment() { return $this->hasOne(Appointment::class); }
    public function decidedBy() { return $this->belongsTo(User::class, 'decided_by'); }
}
