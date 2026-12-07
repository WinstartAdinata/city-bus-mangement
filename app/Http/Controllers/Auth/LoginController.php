<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (auth()->user()->role->name === 'admin') {
                return redirect()
                    ->intended(route('accounts.index'))
                    ->with('success', __('messages.auth.login_success'));
            }

            return redirect()
                ->intended(route('dashboard.index'))
                ->with('success', __('messages.auth.login_success'));
        }

        return back()
            ->withErrors([
                'email' => __('messages.auth.failed'),
            ])
            ->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('info', __('messages.auth.logout_success'));
    }
}
