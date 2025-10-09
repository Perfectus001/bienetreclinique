<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guardian extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'relation',
        'user_id'
    ];

    public function children()
    {
        return $this->hasMany(Child::class, 'guardian_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
