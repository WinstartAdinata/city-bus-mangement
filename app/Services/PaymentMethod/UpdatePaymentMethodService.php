<?php

namespace App\Services\PaymentMethod;

use App\Models\PaymentMethod;

class UpdatePaymentMethodService
{
    public function execute(
        PaymentMethod $paymentMethod,
        array $data
    ): bool {
        return $paymentMethod->update($data);
    }
}
