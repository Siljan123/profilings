<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HouseHold extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'household_no',
        'household_head',
        'purok',
        'address',
        'house_ownership',
        'house_type',
        'electricity',
        'electricity_provider',
        'monthly_income',
        'livelihood',
        'beneficiaries',
        'disaster_risk',

    ];

    protected $casts = [
        'beneficiaries' => 'array',
        'disaster_risk' => 'array',
        'electricity' => 'boolean',
    ];

    // Relationship with Residents
    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class, 'house_hold_id');
    }

    // Get the total number of residents in this household
    public function getTotalResidentsAttribute(): int
    {
        return $this->residents()->count();
    }

    // Get household head as a resident if stored as ID
    public function head()
    {
        return $this->residents()->where('id', $this->household_head)->first();
    }

    // Scope to get households with residents
    public function scopeWithResidents($query)
    {
        return $query->has('residents');
    }
}
