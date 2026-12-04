<?php

namespace App\Services\PaymentMethod;

use App\Models\PaymentMethod;

class GetPaymentMethodListService
{
    public function execute()
    {
        return PaymentMethod::orderBy('updated_at', 'desc')
            ->paginate(5);
    }
}
