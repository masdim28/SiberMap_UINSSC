<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationPoint extends Model
{
    protected $fillable = [
        'location_id',
        'building_id',
        'name',
        'type',
        'position_x',
        'position_y',
        'latitude',
        'longitude',
        'status',
        'panorama',
    ];

    protected $casts = [
        'position_x' => 'float',
        'position_y' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
        'status' => 'boolean',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function outgoingPaths(): HasMany
    {
        return $this->hasMany(
            NavigationPath::class,
            'from_point_id'
        );
    }

    public function incomingPaths(): HasMany
    {
        return $this->hasMany(
            NavigationPath::class,
            'to_point_id'
        );
    }
}
