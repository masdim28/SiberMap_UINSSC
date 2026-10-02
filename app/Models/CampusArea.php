<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampusArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'name',
        'type',
        'position_x',
        'position_y',
        'width',
        'height',
        'description',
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
     * Area ini berada di lokasi/kampus mana.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}