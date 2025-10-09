<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Child extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'sex',
        'guardian_id',
        'address',
        'is_schooled',
        'school_level',
        'sleeps_well',
        'sleep_hours',
        'activity',
    ];

    public function guardian()
    {
        return $this->belongsTo(Guardian::class, 'guardian_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

        // Un enfant peut avoir plusieurs consultations
    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'child_id');
    }

    // Un enfant peut avoir plusieurs hospitalisations
    public function hospitalizations()
    {
        return $this->hasMany(Hospitalization::class, 'child_id');
    }

    //Un enfant peut avoir plusieurs allergies
    public function allergies()
    {
        return $this->hasMany(Allergie::class, 'child_id');
    }

    // Un enfant peut avoir plusieurs chirurgies
    public function surgeries()
    {
        return $this->hasMany(Surgery::class, 'child_id');
    }

    // Un enfant peut avoir plusieurs vaccinations
    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class, 'child_id');
    }

    // Un enfant peut avoir un historique familial
    public function familyHistories()
    {
        return $this->hasMany(FamilyHistory::class, 'child_id');
    }

    // Un enfant peut avoir plusieurs types d’alimentation
    public function feedings()
    {
        return $this->hasMany(Feeding::class, 'child_id');
    }
}
