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
        'name',
        'email',
        'telephone',
        'adresse',
        'code_appointment',
        'date_appointment',
        'time_appointment',
        'description',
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
}
