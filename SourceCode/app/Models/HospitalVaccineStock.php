<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HospitalVaccineStock extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'hospital_id',
        'vaccine_id',
        'quantity',
        'expiration_date',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'doses_used' => 'integer',
        'expiration_date' => 'date',
    ];

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function vaccine(): BelongsTo
    {
        return $this->belongsTo(Vaccine::class);
    }
}
