<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function getUsers(Request $request)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $users = User::with('role')->get();
        return response()->json($users);
    }

    public function getUser($id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        $user = User::with('role')->findOrFail($id);
        return response()->json($user);
    }

    public function updateUser(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,'.$id,
            'telefono' => 'nullable|string|max:20',
            'rol_id'   => 'nullable|integer|exists:roles,id',
        ]);

        $user->update($validated);
        return response()->json(['message' => 'Usuario actualizado correctamente', 'user' => $user->load('role')]);
    }

    public function destroyUser($id)
    {
        if (!Auth::check() || Auth::user()->role->nombre !== 'Admin') {
            return response()->json(['message' => 'No autorizado'], 403);
        }
        
        $user = User::findOrFail($id);
        
        // Prevent deleting oneself
        if (Auth::id() === $user->id) {
            return response()->json(['message' => 'No puedes eliminarte a ti mismo'], 400);
        }

        $user->delete();
        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }
}
