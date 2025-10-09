<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospitalization extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'reason',
        'history_of_illness',
        'hospitalization_date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
