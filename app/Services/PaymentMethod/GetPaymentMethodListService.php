<?php

namespace App\Services\PaymentMethod;

use App\Models\PaymentMethod;

class GetPaymentMethodListService
{
    public function execute()
    {
        return PaymentMethod::orderBy('id')
            ->paginate(5);
    }
}
