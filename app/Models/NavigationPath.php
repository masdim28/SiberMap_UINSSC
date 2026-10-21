<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NavigationPath extends Model
{
    protected $fillable = [
        'location_id',
        'from_point_id',
        'to_point_id',
        'distance',
        'status',
    ];

    protected $casts = [
        'distance' => 'float',
        'status' => 'boolean',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function fromPoint(): BelongsTo
    {
        return $this->belongsTo(
            NavigationPoint::class,
            'from_point_id'
        );
    }

    public function toPoint(): BelongsTo
    {
        return $this->belongsTo(
            NavigationPoint::class,
            'to_point_id'
        );
    }
}
