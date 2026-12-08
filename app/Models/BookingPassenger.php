<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\Gender;
use App\Enums\PassengerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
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
        'seat_code',
        'seat_class_name',
        'passenger_price',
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

    public function scopePaid(Builder $query): Builder
    {
        return $query->whereHas(
            'booking',
            fn(Builder $booking) => $booking->where('status', BookingStatus::Paid->value)
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $name = $this->lastname . ' / ' . $this->firstname;

                if ($this->passenger_type === PassengerType::Child) {
                    return $name;
                }

                return $name . match ($this->gender) {
                    Gender::Male => ', Mr.',
                    Gender::Female => ', Miss',
                    default => '',
                };
            }
        );
    }
}
