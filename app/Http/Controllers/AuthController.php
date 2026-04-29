<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Cargar el rol para enviarlo al fronend
            $user = Auth::user()->load('role');
            return response()->json($user);
        }

        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20'
        ]);

        $validated['password'] = Hash::make($validated['password']);
        
        // Asignar rol por defecto (ej. rol 2 = User)
        $role = Role::where('nombre', 'User')->first();
        $validated['rol_id'] = $role ? $role->id : 2;

        $user = User::create($validated);

        Auth::login($user);
        
        return response()->json($user->load('role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Desconectado']);
    }

    public function me(Request $request)
    {
        if (Auth::check()) {
            return response()->json(Auth::user()->load('role'));
        }
        return response()->json(null, 401);
    }
}
