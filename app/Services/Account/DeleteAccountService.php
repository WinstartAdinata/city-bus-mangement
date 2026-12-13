<?php

namespace App\Services\Account;

use App\Models\User;

class DeleteAccountService
{
    public function execute(User $account): bool
    {
        if ($account->bookings()->exists()) {
            return false;
        }

        return $account->delete();
    }
}
