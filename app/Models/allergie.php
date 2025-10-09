<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class allergie extends Model
{
       //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'allergy_name',
        'reaction',
        'treatment',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
