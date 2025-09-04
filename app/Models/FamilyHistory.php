<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FamilyHistory extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'disease_name',
        'family_relation',
    ];  

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }

    
}
