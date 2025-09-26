<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use \App\Models\User;
class UserController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);
            echo "Validated data: ";
            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => bcrypt($validatedData['password']),
            ]);
            return new JsonResponse(['message' => 'User registered successfully', 'user' => $user], 201, [], true);

        } catch (\Throwable $th) {
            throw $th;
            return new JsonResponse(['message' => 'Registration failed', 'error' => $th->getMessage()], 400, [], true);
        }
        

    }
    public function index()
    {
        return new JsonResponse(['message' => 'User index'], 200, [], true);
    }
}

