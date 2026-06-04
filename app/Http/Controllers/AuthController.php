<?php

namespace App\Http\Controllers;

use App\Notifications\RegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register()
    {
        $canChooseRole = Auth::check() && Auth::user()->hasRole('super_admin');
        $roles = $canChooseRole ? User::ROLES : ['client' => User::ROLES['client']];

        return view('auth.register', compact('roles', 'canChooseRole'));
    }

    public function registerUser(Request $request)
    {
        $canChooseRole = Auth::check() && Auth::user()->hasRole('super_admin');

        $rules = [

            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',

        ];

        if ($canChooseRole) {
            $rules['role'] = ['required', Rule::in(array_keys(User::ROLES))];
        }

        $request->validate($rules);

        $user = User::create([

            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $canChooseRole ? $request->role : 'client',

        ]);

        $user->notify(new RegistrationNotification($canChooseRole));

        return redirect('/login');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginUser(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials))
        {
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
