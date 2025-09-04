<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vaccination extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'vaccine_name',
        'vaccination_date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
