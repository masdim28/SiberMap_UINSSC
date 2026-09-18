<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomPanorama extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'panorama',
        'title',
        'description',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}