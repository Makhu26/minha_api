<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|string|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],     // 2. Corrigido para $validated
        'email' => $validated['email'],   // 2. Corrigido para $validated
        'password' => bcrypt($validated['password']), // 2. Corrigido para $validated
    ]);

    $token = $user->createToken('api_token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token,
    ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'requierd',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['Credenciais inválidas.'],
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('api_token')->plainTextToken;

        /*return response()->json([
            'user' => $user,
            'token' => $token,
        ]);*/
        return redirect()->route('profile.dashboard')->with('success', 'Bem vindo!');

    }

    public function logout(Request $request)
    {
        /*$request->user()->currentAccessToken()->delete();
        //return response()->json(['message' =>'Logout feito com sucesso']);
        //return redirect()->route('login')->with('success', 'Deslogado com successo!');

        if ($request->user()) {
        $request->user()->currentAccessToken()->delete();
        }

        // Se for uma aplicação Web/Blade:
        return redirect('/login')->with('success', 'Deslogado!');*/

         Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Deslogado com Sucesso!');


    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }


}
