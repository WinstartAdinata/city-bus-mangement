<?php

namespace App\Services\PaymentMethod;

use App\Models\PaymentMethod;

class CreatePaymentMethodService
{
    public function execute(array $data): PaymentMethod
    {
        return PaymentMethod::create($data);
    }
}
