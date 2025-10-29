<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Guardian extends Authenticatable
{
    //
    use Notifiable;
    use HasFactory;
    protected $fillable = [
        'full_name',
        'phone',
        'identification_number',
        'email',
        'address',
        'password',
        'is_active',
    ];

    // Relations existantes
    public function children()
    {
        return $this->hasMany(Child::class, 'guardian_id');
    }

        protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    


    public function hasAccount()
    {
        return !is_null($this->password);
    }
}
