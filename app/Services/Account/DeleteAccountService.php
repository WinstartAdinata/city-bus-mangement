<?php

namespace App\Services\Account;

use App\Models\User;

class DeleteAccountService
{
    public function execute(User $account): ?bool
    {
        return $account->delete();
    }
}
