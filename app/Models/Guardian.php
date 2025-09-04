<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guardian extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'fullname',
        'phone',
        'email',
        'relationship_to_child',
    ];

    public function children()
    {
        return $this->hasMany(Child::class, 'guardian_id');
    }
}
