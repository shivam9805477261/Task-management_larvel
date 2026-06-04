<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Notifications\RegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends ApiController
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create($validated + ['role' => 'client']);

        $user->notify(new RegistrationNotification);

        return $this->success([
            'access_token' => $user->createToken('api-token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 'Registered successfully', 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        return $this->success([
            'access_token' => $user->createToken('api-token')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user,
        ], 'Login successful');
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();

        if (! $token) {
            return $this->error('No active API token found.', 401);
        }

        $token->delete();

        return $this->success([], 'Logged out successfully');
    }
}
