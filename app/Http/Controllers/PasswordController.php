<?php

namespace App\Http\Controllers;

use App\Http\Requests\Password\UpdatePasswordRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function edit()
    {
        return view('password.edit');
    }

    public function update(UpdatePasswordRequest $request)
    {
        Auth::user()->update([
            'password' => Hash::make($request->validated('new_password')),
        ]);

        return redirect()
            ->route('dashboard.index')
            ->with('success', __('messages.password.success'));
    }
}
