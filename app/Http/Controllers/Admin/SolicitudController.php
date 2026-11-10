<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = [
            ['id' => 101, 'adoptante' => 'Ana Torres', 'mascota' => 'Misu', 'fecha' => '2026-11-02', 'estado' => 'Pendiente'],
            ['id' => 102, 'adoptante' => 'Luis Pérez', 'mascota' => 'Firulais', 'fecha' => '2026-11-03', 'estado' => 'En revisión'],
            ['id' => 103, 'adoptante' => 'María Rojas', 'mascota' => 'Rocky', 'fecha' => '2026-11-04', 'estado' => 'Aceptada'],
            ['id' => 104, 'adoptante' => 'Carlos Díaz', 'mascota' => 'Luna', 'fecha' => '2026-10-28', 'estado' => 'Rechazada'],
        ];

        return view('admin.solicitudes.index', compact('solicitudes'));
    }
}
