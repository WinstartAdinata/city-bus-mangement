<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\StoreAccountRequest;
use App\Http\Requests\Account\UpdateAccountRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->select('users.*')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->with('role')
            ->orderBy('roles.name', 'asc')
            ->orderBy('users.updated_at', 'desc')
            ->paginate(10);

        return view('account.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('account.create', compact('roles'));
    }

    public function store(StoreAccountRequest $request)
    {
        $data = $request->validated();

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('accounts.index')
            ->with('success', 'Account created successfully.');
    }

    public function edit(User $account)
    {
        $roles = Role::orderBy('name')->get();

        return view('account.edit', compact('account', 'roles'));
    }

    public function update(UpdateAccountRequest $request, User $account)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $account->update($data);

        return redirect()->route('accounts.index')
            ->with('success', 'Account updated successfully.');
    }

    public function destroy(User $account)
    {
        if ($account->id === auth()->id()) {
            return redirect()->route('accounts.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $account->delete();

        return redirect()->route('accounts.index')
            ->with('success', 'Account deleted successfully.');
    }
}
