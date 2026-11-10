<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EntrevistaController extends Controller
{
    public function index()
    {
        $entrevistas = [
            ['id' => 1, 'adoptante' => 'María Rojas', 'mascota' => 'Rocky', 'fecha' => '2026-11-12', 'hora' => '10:00', 'tipo' => 'Visita al refugio'],
            ['id' => 2, 'adoptante' => 'Luis Pérez', 'mascota' => 'Firulais', 'fecha' => '2026-11-13', 'hora' => '15:30', 'tipo' => 'Entrevista virtual'],
            ['id' => 3, 'adoptante' => 'Ana Torres', 'mascota' => 'Misu', 'fecha' => '2026-11-15', 'hora' => '09:00', 'tipo' => 'Visita al hogar'],
        ];

        return view('admin.entrevistas.index', compact('entrevistas'));
    }

    public function create()
    {
        return view('admin.entrevistas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'solicitud' => ['required', 'string', 'max:100'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'tipo' => ['required', 'in:Entrevista virtual,Visita al refugio,Visita al hogar'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ]);

        return redirect()->route('admin.entrevistas.index')
            ->with('exito', 'Formulario válido. (En el Hito 1 todavía no se guarda en la base de datos.)');
    }
}
