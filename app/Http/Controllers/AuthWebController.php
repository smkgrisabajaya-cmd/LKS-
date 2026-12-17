<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuthWeb;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthWebController extends Controller
{
    public function index1()
    {
        return view('auth.register');
    }
    public function index2()
    {
        return view('auth.login');
    }
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:auth_webs,email',
            'password' => 'required|string|min:6',
        ]);

        AuthWeb::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'Berhasil Register',
            'redirect' => '/loginIndex'
        ]);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|min:6'
        ]);

        $user = AuthWeb::where('email', $validated['email'])->first();
        if ($user && Hash::check($validated['password'], $user->password)) {

            if ($user->role === 'admin') {
                $redirect = '/dashboardAdmin';
            } else {
                $redirect = '/dashboardUser';
            }

            $token = $user->createToken('token_id')->plainTextToken;
            return response()->json([
                'message' => 'Berhasil Login',
                'token' => $token,
                'redirect' => $redirect
            ]);

        } else {
            return response()->json([
                'message' => 'Email atau Password salah',
                'redirect' => '/loginIndex'
            ],401);
        }
    }
}
