<?php

namespace App\Models;

use App\Enums\SeatClass;
use App\Enums\SeatDeck;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seat extends Model
{
    public $timestamps = false;

    protected $fillable = ['bus_id', 'seat_code', 'deck', 'seat_class', 'price'];

    protected function casts(): array
    {
        return [
            'deck' => SeatDeck::class,
            'seat_class' => SeatClass::class,
        ];
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function bookingPassengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }
}
