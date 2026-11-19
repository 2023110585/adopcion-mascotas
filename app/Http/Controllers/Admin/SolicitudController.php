<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SolicitudController extends Controller
{
    /** Lista las solicitudes; opcionalmente filtradas por estado (RF12). */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $solicitudes = Solicitud::with(['user', 'mascota'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->get();

        return view('admin.solicitudes.index', compact('solicitudes', 'estado'));
    }

    /** Detalle de una solicitud para evaluarla. */
    public function show(Solicitud $solicitud)
    {
        $solicitud->load(['user', 'mascota']);

        return view('admin.solicitudes.show', compact('solicitud'));
    }

    /** Acepta la solicitud y marca la mascota "En proceso" de adopción. */
    public function aceptar(Solicitud $solicitud)
    {
        if ($error = $this->noSePuedeEvaluar($solicitud)) {
            return back()->withErrors(['estado' => $error]);
        }

        DB::transaction(function () use ($solicitud) {
            $solicitud->update(['estado' => 'Aceptada']);
            $solicitud->mascota->update(['estado' => 'En proceso']);
        });

        return redirect()->route('admin.solicitudes.show', $solicitud)
            ->with('exito', 'La solicitud fue aceptada. Ahora puedes programar la entrevista.');
    }

    /** Rechaza la solicitud. */
    public function rechazar(Solicitud $solicitud)
    {
        if ($error = $this->noSePuedeEvaluar($solicitud)) {
            return back()->withErrors(['estado' => $error]);
        }

        $solicitud->update(['estado' => 'Rechazada']);

        return redirect()->route('admin.solicitudes.show', $solicitud)
            ->with('exito', 'La solicitud fue rechazada.');
    }

    /** Devuelve un mensaje de error si la solicitud ya no se puede evaluar; si no, null. */
    private function noSePuedeEvaluar(Solicitud $solicitud): ?string
    {
        if ($solicitud->estado !== 'Pendiente') {
            return 'Solo se pueden evaluar solicitudes pendientes.';
        }

        if ($solicitud->mascota->estado === 'Adoptada') {
            return 'La mascota ya fue adoptada.';
        }

        return null;
    }
}
