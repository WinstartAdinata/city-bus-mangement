<?php

namespace App\Services\Account;

use App\Models\User;

class GetAccountListService
{
    public function execute()
    {
        return User::query()
            ->select('users.*')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->with('role')
            ->orderBy('roles.name', 'asc')
            ->orderBy('users.updated_at', 'desc')
            ->paginate(10);
    }
}
