<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entrevista;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EntrevistaController extends Controller
{
    /** Lista las entrevistas programadas, de la más próxima a la más lejana. */
    public function index()
    {
        $entrevistas = Entrevista::with(['solicitud.user', 'solicitud.mascota'])
            ->orderBy('fecha')
            ->orderBy('hora')
            ->get();

        return view('admin.entrevistas.index', compact('entrevistas'));
    }

    /** Formulario: solo se pueden programar solicitudes aceptadas que aún no tengan entrevista. */
    public function create(Request $request)
    {
        $solicitudes = Solicitud::with(['user', 'mascota'])
            ->where('estado', 'Aceptada')
            ->doesntHave('entrevista')
            ->get();
        $solicitudId = $request->query('solicitud_id');

        return view('admin.entrevistas.create', compact('solicitudes', 'solicitudId'));
    }

    /** Programa una entrevista o visita (RF13). */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'solicitud_id' => [
                'required',
                Rule::exists('solicitudes', 'id')->where('estado', 'Aceptada'),
                Rule::unique('entrevistas', 'solicitud_id'),
            ],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'tipo' => ['required', 'in:Entrevista virtual,Visita al refugio,Visita al hogar'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], [
            'solicitud_id.required' => 'Selecciona una solicitud.',
            'solicitud_id.exists' => 'Solo se pueden programar entrevistas para solicitudes aceptadas.',
            'solicitud_id.unique' => 'Esa solicitud ya tiene una entrevista programada.',
        ]);

        Entrevista::create($datos);

        return redirect()->route('admin.entrevistas.index')
            ->with('exito', 'La entrevista fue programada correctamente.');
    }

    /** Cancela (elimina) una entrevista programada. */
    public function destroy(Entrevista $entrevista)
    {
        $entrevista->delete();

        return redirect()->route('admin.entrevistas.index')
            ->with('exito', 'La entrevista fue cancelada.');
    }
}
