<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'brand',
        'bus_type_id',
        'color',
        'plate_number',
    ];

    public function busType(): BelongsTo
    {
        return $this->belongsTo(BusType::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
