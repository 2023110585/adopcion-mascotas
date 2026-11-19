<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entrevista;
use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;

class DashboardController extends Controller
{
    /** Panel del administrador con cifras reales de la base de datos. */
    public function index()
    {
        $resumen = [
            ['titulo' => 'Mascotas disponibles', 'valor' => Mascota::disponibles()->count()],
            ['titulo' => 'Solicitudes pendientes', 'valor' => Solicitud::where('estado', 'Pendiente')->count()],
            ['titulo' => 'Entrevistas próximas', 'valor' => Entrevista::whereDate('fecha', '>=', today())->count()],
            ['titulo' => 'Adopciones concretadas', 'valor' => Mascota::where('estado', 'Adoptada')->count()],
            ['titulo' => 'Adoptantes registrados', 'valor' => User::where('role', User::ROL_ADOPTANTE)->count()],
        ];

        return view('admin.dashboard', compact('resumen'));
    }
}
