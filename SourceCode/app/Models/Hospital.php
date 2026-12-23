<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hospital extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'facility_type',
        'district',
        'website',
        'registration_number',
        'contact_person',
        'contact_designation',
        'cost_model',
        'service_hours',
        'notes',
        'status',
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function availableVaccineStocks(): HasMany
    {
        return $this->hasMany(HospitalVaccineStock::class)
            ->whereColumn('quantity', '>', 'doses_used')
            ->where(function ($query) {
                $query->whereNull('expiration_date')
                    ->orWhereDate('expiration_date', '>=', today());
            });
    }

}
