<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Surgery extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'child_id',
        'surgery_name',
        'surgery_date',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
