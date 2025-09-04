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
        'disease_name',
        'family_relation',
        'appointment_date',
        'appointment_time',
        'reason',
        'symptoms',
        'symptom_start_date',
        'consultation_type',
        'status',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
