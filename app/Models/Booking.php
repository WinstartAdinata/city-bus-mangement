<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'book_code',
        'user_id',
        'trip_id',
        'payment_method_id',
        'booked_at',
        'status',
        'total_amount',
        'booker_name',
        'payment_method_name',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'status' => BookingStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $b->booker_name = $b->user->firstname . ' ' . $b->user->lastname;
            $b->payment_method_name = $b->paymentMethod->name;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }
}
