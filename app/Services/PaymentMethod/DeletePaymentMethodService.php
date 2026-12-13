<?php

namespace App\Services\PaymentMethod;

use App\Models\Booking;
use App\Models\PaymentMethod;

class DeletePaymentMethodService
{
    public function execute(PaymentMethod $paymentMethod): bool
    {
        if (Booking::where('payment_method_id', $paymentMethod->id)->exists()) {
            return false;
        }

        return $paymentMethod->delete();
    }
}
