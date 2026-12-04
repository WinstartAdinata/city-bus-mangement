<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $data = $request->validated();

        unset($data['password_confirmation']);

        User::create([
            ...$data,
            'password' => Hash::make($data['password']),
            'role_id' => Role::where('name', 'user')->value('id'),
        ]);

        return redirect()->route('login')
            ->with('success', __('messages.auth.registered'));
    }
}
