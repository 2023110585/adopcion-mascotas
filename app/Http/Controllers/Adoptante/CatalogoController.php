<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        $especie = $request->query('especie');
        $buscar = $request->query('buscar');

        $mascotas = Mascota::disponibles()
            ->filtrar($especie, $buscar)
            ->orderBy('nombre')
            ->get();

        return view('adoptante.catalogo.index', compact('mascotas', 'especie', 'buscar'));
    }

    public function show(Mascota $mascota)
    {
        $yaSolicito = auth()->user()->solicitudes()->where('mascota_id', $mascota->id)->exists();

        return view('adoptante.catalogo.show', compact('mascota', 'yaSolicito'));
    }
}
