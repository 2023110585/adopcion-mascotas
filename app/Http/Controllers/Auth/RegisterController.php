<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // El tipo de usuario NUNCA viene del formulario: el registro público crea adoptantes (RF01).
        $user = User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'role' => User::ROL_ADOPTANTE,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->rutaPanel())->with('exito', '¡Registro exitoso! Bienvenido/a, '.$user->name.'.');
    }
}
