<?php

namespace App\Models;

use App\Enums\SeatClass;
use App\Enums\SeatDeck;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    protected $fillable = ['bus_id', 'seat_code', 'deck', 'seat_class_id', 'row_number', 'column_number', 'price'];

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

    public function seatClass(): BelongsTo
    {
        return $this->belongsTo(SeatClass::class);
    }
}
