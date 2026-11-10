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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'telefono' => ['nullable', 'digits:9'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ]);

        return redirect()->route('adoptante.perfil.edit')
            ->with('exito', 'Formulario válido. (En el Hito 1 todavía no se guarda en la base de datos.)');
    }
}
