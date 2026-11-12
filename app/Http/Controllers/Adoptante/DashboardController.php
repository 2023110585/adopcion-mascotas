<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use App\Models\Mascota;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $resumen = [
            ['titulo' => 'Mascotas disponibles', 'valor' => Mascota::disponibles()->count()],
            ['titulo' => 'Mis solicitudes', 'valor' => $user->solicitudes()->count()],
            ['titulo' => 'Solicitudes pendientes', 'valor' => $user->solicitudes()->where('estado', 'Pendiente')->count()],
        ];

        return view('adoptante.dashboard', compact('resumen'));
    }
}
