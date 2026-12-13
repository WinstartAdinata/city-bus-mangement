<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\StoreAccountRequest;
use App\Http\Requests\Account\UpdateAccountRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\Account\CreateAccountService;
use App\Services\Account\DeleteAccountService;
use App\Services\Account\GetAccountListService;
use App\Services\Account\UpdateAccountService;

class AccountController extends Controller
{
    public function index(GetAccountListService $service)
    {
        $users = $service->execute();

        return view('account.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('account.create', compact('roles'));
    }

    public function store(
        StoreAccountRequest $request,
        CreateAccountService $service
    ) {
        $service->execute($request->validated());

        return redirect()
            ->route('accounts.index')
            ->with('success', __('messages.account.created'));
    }

    public function edit(User $account)
    {
        $roles = Role::orderBy('name')->get();

        return view('account.edit', compact('account', 'roles'));
    }

    public function update(
        UpdateAccountRequest $request,
        User $account,
        UpdateAccountService $service
    ) {
        $service->execute($account, $request->validated());

        return redirect()
            ->route('accounts.index')
            ->with('success', __('messages.account.updated'));
    }

    public function destroy(
        User $account,
        DeleteAccountService $service
    ) {
        if ($account->id === auth()->id()) {
            return redirect()
                ->route('accounts.index')
                ->with('error', __('messages.account.delete_self'));
        }

        if (!$service->execute($account)) {
            return redirect()
                ->route('accounts.index')
                ->with('error', __('messages.account.delete_has_bookings'));
        }

        return redirect()
            ->route('accounts.index')
            ->with('success', __('messages.account.deleted'));
    }
}
