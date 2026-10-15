<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\FloorNavigationPoint;
use App\Models\FloorNavigationPath;

class Floor extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_id',
        'floor_number',
        'name',
        'panorama',
        'real_width_m',
        'real_height_m',
        'boundary',
    ];

    protected $casts = [
        'floor_number' => 'integer',
        'real_width_m' => 'float',
        'real_height_m' => 'float',
        'boundary' => 'array',
    ];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
    public function floorNavigationPoints()
{
    return $this->hasMany(FloorNavigationPoint::class);
}

public function floorNavigationPaths()
{
    return $this->hasMany(FloorNavigationPath::class);
}
}