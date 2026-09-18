<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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

    public function floor()
{
    return $this->belongsTo(Floor::class);
}

public function images()
{
    return $this->hasMany(RoomImage::class);
}

public function panoramas()
{
    return $this->hasMany(RoomPanorama::class);
}
}