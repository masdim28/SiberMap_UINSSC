<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Room;

class FloorNavigationPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'floor_id',
        'room_id',
        'outdoor_point_id',
        'name',
        'type',
        'position_x',
        'position_y',
        'width',
        'height',
        'connector_key',
        'panorama',
        'status',
    ];

    protected $casts = [
        'position_x' => 'float',
        'position_y' => 'float',
        'width' => 'float',
        'height' => 'float',
        'status' => 'boolean',
    ];

    /**
     * Titik navigasi berada pada lantai tertentu.
     */
    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    /**
     * Titik navigasi terhubung ke ruangan tertentu (opsional).
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Titik pintu masuk gedung terhubung ke titik pintu luar kampus (opsional).
     */
    public function outdoorPoint(): BelongsTo
    {
        return $this->belongsTo(NavigationPoint::class, 'outdoor_point_id');
    }

    /**
     * Jalur yang keluar dari titik ini.
     */
    public function outgoingPaths(): HasMany
    {
        return $this->hasMany(
            FloorNavigationPath::class,
            'from_point_id'
        );
    }

    /**
     * Jalur yang masuk ke titik ini.
     */
    public function incomingPaths(): HasMany
    {
        return $this->hasMany(
            FloorNavigationPath::class,
            'to_point_id'
        );
    }
}