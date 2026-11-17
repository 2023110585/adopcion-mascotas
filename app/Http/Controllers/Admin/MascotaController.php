<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    /** Reglas de validación compartidas por "registrar" y "editar". */
    private function reglas(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', 'in:Perro,Gato,Otro'],
            'raza' => ['required', 'string', 'max:100'],
            'edad_meses' => ['required', 'integer', 'min:0', 'max:300'],
            'sexo' => ['required', 'in:Macho,Hembra'],
            'tamano' => ['required', 'in:Pequeño,Mediano,Grande'],
            'estado' => ['required', 'in:Disponible,En proceso,Adoptada'],
            'descripcion' => ['required', 'string', 'max:1000'],
        ];
    }

    /** Lista todas las mascotas con su cantidad de solicitudes. */
    public function index()
    {
        $mascotas = Mascota::withCount('solicitudes')->orderBy('nombre')->get();

        return view('admin.mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        $mascota = new Mascota(['estado' => 'Disponible', 'tamano' => 'Mediano']);

        return view('admin.mascotas.create', compact('mascota'));
    }

    /** Registra una nueva mascota (RF04). */
    public function store(Request $request)
    {
        Mascota::create($request->validate($this->reglas()));

        return redirect()->route('admin.mascotas.index')
            ->with('exito', 'La mascota fue registrada correctamente.');
    }

    public function edit(Mascota $mascota)
    {
        return view('admin.mascotas.edit', compact('mascota'));
    }

    /** Actualiza los datos y el estado de la mascota (RF05, RF15). */
    public function update(Request $request, Mascota $mascota)
    {
        $mascota->update($request->validate($this->reglas()));

        return redirect()->route('admin.mascotas.index')
            ->with('exito', 'Los datos de la mascota fueron actualizados.');
    }

    /** Elimina la mascota solo si no tiene solicitudes (para conservar el historial, RF16). */
    public function destroy(Mascota $mascota)
    {
        if ($mascota->solicitudes()->exists()) {
            return back()->withErrors([
                'eliminar' => 'No se puede eliminar a '.$mascota->nombre.' porque tiene solicitudes. Márcala como "Adoptada" en su lugar.',
            ]);
        }

        $mascota->delete();

        return redirect()->route('admin.mascotas.index')
            ->with('exito', 'La mascota fue eliminada.');
    }
}
