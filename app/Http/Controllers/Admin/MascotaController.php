<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    private function mascotas(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Firulais', 'especie' => 'Perro', 'raza' => 'Mestizo', 'edad' => '2 años', 'estado' => 'Disponible'],
            ['id' => 2, 'nombre' => 'Misu', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad' => '1 año', 'estado' => 'En proceso'],
            ['id' => 3, 'nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad' => '4 años', 'estado' => 'Disponible'],
            ['id' => 4, 'nombre' => 'Luna', 'especie' => 'Gato', 'raza' => 'Común europeo', 'edad' => '6 meses', 'estado' => 'Adoptada'],
        ];
    }

    public function index()
    {
        return view('admin.mascotas.index', ['mascotas' => $this->mascotas()]);
    }

    public function create()
    {
        return view('admin.mascotas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', 'in:Perro,Gato,Otro'],
            'raza' => ['required', 'string', 'max:100'],
            'edad_meses' => ['required', 'integer', 'min:0', 'max:300'],
            'sexo' => ['required', 'in:Macho,Hembra'],
            'estado' => ['required', 'in:Disponible,En proceso,Adoptada'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        // Hito 1: todavía no se guardan datos.
        return redirect()->route('admin.mascotas.index')
            ->with('exito', 'Formulario válido. (En el Hito 1 todavía no se guarda en la base de datos.)');
    }
}
