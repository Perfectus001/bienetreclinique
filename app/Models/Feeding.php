<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feeding extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'feeding_type',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
