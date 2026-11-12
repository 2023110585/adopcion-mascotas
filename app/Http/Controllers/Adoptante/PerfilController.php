<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function edit()
    {
        return view('adoptante.perfil.edit');
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'digits:9'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->update($datos);

        return redirect()->route('adoptante.perfil.edit')
            ->with('exito', 'Tus datos fueron actualizados correctamente.');
    }
}
