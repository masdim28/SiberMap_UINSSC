<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'compass_bearing',
        'boundary',
    ];

    protected $casts = [
        'floor_number' => 'integer',
        'real_width_m' => 'float',
        'real_height_m' => 'float',
        'compass_bearing' => 'float',
        'boundary' => 'array',
    ];

    protected $appends = [
        'effective_compass_bearing',
    ];

    /**
     * Hitung arah kompas efektif lantai (derajat arah Utara).
     * Jika lantai memiliki custom compass_bearing, gunakan itu.
     * Jika tidak, otomatis dihitung dari orientasi kampus dikurangi rotasi gedung.
     */
    public function getEffectiveCompassBearingAttribute(): float
    {
        if ($this->compass_bearing !== null) {
            return (float) $this->compass_bearing;
        }

        $locBearing = (float) ($this->building?->location?->compass_bearing ?? 0);
        $bldRotation = (float) ($this->building?->rotation ?? 0);
        $bearing = fmod(($locBearing - $bldRotation), 360);

        return $bearing < 0 ? $bearing + 360 : $bearing;
    }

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
