<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Datos de ejemplo (sin base de datos)
        $resumen = [
            ['titulo' => 'Mascotas disponibles', 'valor' => 12],
            ['titulo' => 'Solicitudes pendientes', 'valor' => 5],
            ['titulo' => 'Entrevistas programadas', 'valor' => 3],
            ['titulo' => 'Adopciones concretadas', 'valor' => 28],
        ];

        return view('admin.dashboard', compact('resumen'));
    }
}
