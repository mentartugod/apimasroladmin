<?php

namespace App\Http\Controllers;

use App\Models\UserApp;
use Illuminate\Http\Request;

class UserAppController extends Controller
{
    public function index()
    {
        $userapps = UserApp::all();
        return response()->json($userapps);
    }

    public function show($id)
    {
        $user = UserApp::findOrFail($id);
        return response()->json($user);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_apps,email',
            'password' => 'required|string|min:6',
            'birth_date' => 'required|date',
        ]);

        $user = UserApp::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'birth_date' => $request->birth_date,
        ]);

        return response()->json($user, 201);
    }

    // =========================
    // ADMIN - BUSCAR USUARIOS
    // =========================
    public function search(Request $request)
    {
        $query = UserApp::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        return response()->json($query->get());
    }

    // =========================
    // ADMIN - ELIMINAR USUARIO
    // =========================
    public function destroy($id)
    {
        $user = UserApp::findOrFail($id);

        // Evitar que se elimine un admin
        if ($user->role === 'admin') {
            return response()->json([
                'message' => 'No se puede eliminar un administrador'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ]);
    }

    // protected $hidden = [
    // 'password',
    // ];
}
