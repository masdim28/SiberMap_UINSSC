<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'latitude',
        'longitude',
        'radius',
        'compass_bearing',
        'status',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'radius' => 'integer',
        'compass_bearing' => 'float',
        'status' => 'boolean',
    ];

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class);
    }

    public function navigationPoints(): HasMany
    {
        return $this->hasMany(NavigationPoint::class);
    }

    public function navigationPaths(): HasMany
    {
        return $this->hasMany(NavigationPath::class);
    }

    public function campusAreas(): HasMany
    {
        return $this->hasMany(CampusArea::class);
    }
}
