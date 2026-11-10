<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $resumen = [
            ['titulo' => 'Mis solicitudes', 'valor' => 2],
            ['titulo' => 'Entrevistas próximas', 'valor' => 1],
            ['titulo' => 'Notificaciones nuevas', 'valor' => 3],
        ];

        return view('adoptante.dashboard', compact('resumen'));
    }
}
