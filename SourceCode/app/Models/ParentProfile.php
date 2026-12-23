<?php

namespace App\Models;

use App\Models\Child;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParentProfile extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'district',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function children()
{
    return $this->hasMany(Child::class);
}
}
