<?php

namespace App\Services\PaymentMethod;

use App\Models\PaymentMethod;

class DeletePaymentMethodService
{
    public function execute(PaymentMethod $paymentMethod): ?bool
    {
        return $paymentMethod->delete();
    }
}
