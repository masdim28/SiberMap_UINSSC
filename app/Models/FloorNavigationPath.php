<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FloorNavigationPath extends Model
{
    use HasFactory;

    protected $fillable = [
        'floor_id',
        'from_point_id',
        'to_point_id',
        'distance',
        'status',
    ];

    protected $casts = [
        'distance' => 'float',
        'status' => 'boolean',
    ];

    /**
     * Jalur berada pada lantai tertentu.
     */
    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    /**
     * Titik awal jalur.
     */
    public function fromPoint(): BelongsTo
    {
        return $this->belongsTo(
            FloorNavigationPoint::class,
            'from_point_id'
        );
    }

    /**
     * Titik tujuan jalur.
     */
    public function toPoint(): BelongsTo
    {
        return $this->belongsTo(
            FloorNavigationPoint::class,
            'to_point_id'
        );
    }
}
