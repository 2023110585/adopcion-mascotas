<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = [
            ['id' => 101, 'mascota' => 'Misu', 'fecha' => '2026-11-02', 'estado' => 'Pendiente'],
            ['id' => 87, 'mascota' => 'Luna', 'fecha' => '2026-09-15', 'estado' => 'Aceptada'],
        ];

        return view('adoptante.solicitudes.index', compact('solicitudes'));
    }

    public function create()
    {
        $mascotas = ['Firulais', 'Misu', 'Rocky', 'Nube'];

        return view('adoptante.solicitudes.create', compact('mascotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mascota' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'digits:9'],
            'direccion' => ['required', 'string', 'max:255'],
            'vivienda' => ['required', 'in:Casa,Departamento'],
            'experiencia' => ['required', 'in:Sí,No'],
            'motivo' => ['required', 'string', 'min:20', 'max:1000'],
            'acepta' => ['accepted'],
        ]);

        return redirect()->route('adoptante.solicitudes.index')
            ->with('exito', 'Formulario válido. (En el Hito 1 todavía no se guarda en la base de datos.)');
    }
}
