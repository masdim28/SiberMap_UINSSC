<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'floor_id',
        'room_number',
        'name',
        'description',
        'capacity',
        'facilities',
        'position_x',
        'position_y',
        'width',
        'height',
        'status',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'position_x' => 'decimal:2',
        'position_y' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RoomImage::class);
    }

    public function roomImages(): HasMany
    {
        return $this->hasMany(RoomImage::class);
    }

    // --- TAMBAHKAN RELASI INI ---
    public function panoramas(): HasMany
    {
        return $this->hasMany(RoomPanorama::class);
    }

    public function roomPanoramas(): HasMany
    {
        return $this->hasMany(RoomPanorama::class);
    }
}