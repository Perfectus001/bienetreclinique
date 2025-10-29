<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\SlugOptions;
use Spatie\Sluggable\HasSlug;

class Appointment extends Model
{
    use HasFactory, HasSlug;
    protected $fillable = [
        'child_id',
        'code_appointment',
        'date_appointment',
        'appointment_time',
        'description',
        'status',
        'isActive',
        'slug'
    ];
    public function getSlugOptions():SlugOptions{
        return SlugOptions::create()
        ->generateSlugsFrom('code_appointment')
        ->saveSlugsTo('slug');
    }
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public function child()
    {
        return $this->belongsTo(Child::class, 'child_id');
    }
}
