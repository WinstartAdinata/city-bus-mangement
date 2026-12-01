<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusType extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'max_seat_lower', 'max_seat_upper'];

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }
}
