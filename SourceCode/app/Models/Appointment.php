<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected $casts = ['appointment_date' => 'date'];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function vaccine()
    {
        return $this->belongsTo(Vaccine::class);
    }
}
