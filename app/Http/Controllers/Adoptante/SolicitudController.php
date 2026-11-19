<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SolicitudController extends Controller
{
    /** Lista las solicitudes del usuario con su entrevista (si ya fue programada). */
    public function index()
    {
        $solicitudes = auth()->user()
            ->solicitudes()
            ->with(['mascota', 'entrevista'])
            ->latest()
            ->get();

        return view('adoptante.solicitudes.index', compact('solicitudes'));
    }

    public function create(Request $request)
    {
        $mascotas = Mascota::disponibles()->orderBy('nombre')->get(['id', 'nombre', 'especie']);
        $mascotaId = $request->query('mascota_id');

        return view('adoptante.solicitudes.create', compact('mascotas', 'mascotaId'));
    }

    /** Registra la solicitud de adopción del usuario (RF10). */
    public function store(Request $request)
    {
        $user = $request->user();

        $datos = $request->validate([
            'mascota_id' => [
                'required',
                Rule::exists('mascotas', 'id')->where('estado', 'Disponible'),
                Rule::unique('solicitudes', 'mascota_id')->where('user_id', $user->id),
            ],
            'telefono' => ['required', 'digits:9'],
            'direccion' => ['required', 'string', 'max:255'],
            'vivienda' => ['required', 'in:Casa,Departamento'],
            'experiencia' => ['required', 'in:Sí,No'],
            'motivo' => ['required', 'string', 'min:20', 'max:1000'],
            'acepta' => ['accepted'],
        ], [
            'mascota_id.required' => 'Selecciona una mascota.',
            'mascota_id.exists' => 'La mascota seleccionada ya no está disponible.',
            'mascota_id.unique' => 'Ya enviaste una solicitud para esta mascota.',
        ]);

        Solicitud::create([
            'user_id' => $user->id,
            'mascota_id' => $datos['mascota_id'],
            'telefono' => $datos['telefono'],
            'direccion' => $datos['direccion'],
            'vivienda' => $datos['vivienda'],
            'experiencia' => $datos['experiencia'],
            'motivo' => $datos['motivo'],
            'estado' => 'Pendiente',
        ]);

        return redirect()->route('adoptante.solicitudes.index')
            ->with('exito', '¡Tu solicitud fue enviada correctamente! Te avisaremos cuando sea revisada.');
    }
}
