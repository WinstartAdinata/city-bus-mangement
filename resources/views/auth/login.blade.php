@extends('layouts.template')

@section('title', 'Login - City Bus Management')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-4">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

            <h1 class="text-2xl font-bold text-blue-950 text-center">
                City Bus Management
            </h1>

            <p class="text-gray-500 text-center mt-2 mb-8">
                Sign in to your account
            </p>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900">

                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-900">

                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-950 hover:bg-blue-900 text-white font-medium rounded-lg py-3 transition">
                    Login
                </button>
            </form>

        </div>

    </div>
@endsection
