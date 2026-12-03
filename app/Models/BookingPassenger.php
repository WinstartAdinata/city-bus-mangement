<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\PassengerType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPassenger extends Model
{
    protected $fillable = [
        'booking_id',
        'trip_id',
        'seat_id',
        'firstname',
        'lastname',
        'birth_date',
        'phone',
        'id_number',
        'gender',
        'passenger_type',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gender' => Gender::class,
            'passenger_type' => PassengerType::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (BookingPassenger $p) {
            $p->seat_code = $p->seat->seat_code;
            $p->seat_class_name = $p->seat->seatClass->name;
        });
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}
