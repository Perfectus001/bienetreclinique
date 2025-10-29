<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consultation extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'symptoms',
        'symptom_start_date',
        'sleeps_well',
        'sleep_hours',
        'Specific_Question',
        'other_concerns',
        'consultation_type',
        'status',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
