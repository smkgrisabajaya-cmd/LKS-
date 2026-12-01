<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuthApiModel;
use Illuminate\Support\Facades\Hash;



class AuthController extends Controller
{
    public function index()
    {
        $allData = AuthApiModel::all();

        return response()->json([
            'message' => 'Data User',
            'data'=> $allData
        ]);
    }
    public function regisApi(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|string',
            'email' => 'required|email|unique:AuthApi,email',
            'password' => 'required|min:6|string',
        ]);

        AuthApiModel::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        return response()->json([
            'message' => 'Data Created',
            'data' => [
                'name' => $validated['name'],
                'email' => $validated['email']
            ]
        ]);
    }

    public function loginApi(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|string',
        ]);

        $dataUser = AuthApiModel::where('email', $validated['email'])->first();
        if ($dataUser && Hash::check($validated['password'], $dataUser->password)) {
            $token = $dataUser->createToken('auth_token')->plainTextToken;
            return Response()->json([
                'message' => 'Successfully Login',
                'token' => $token,
                'data' => [
                    'name' => $dataUser['name'],
                    'email' => $dataUser['email']
                ]
            ]);
        }
        return response()->json([
            'message' => 'Email atau Password salah'
        ], 401);
    }
}


