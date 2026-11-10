<?php

namespace App\Http\Controllers\Adoptante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index(Request $request)
    {
        // Datos de ejemplo (sin base de datos)
        $mascotas = [
            ['nombre' => 'Firulais', 'especie' => 'Perro', 'raza' => 'Mestizo', 'edad' => '2 años', 'estado' => 'Disponible'],
            ['nombre' => 'Misu', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad' => '1 año', 'estado' => 'Disponible'],
            ['nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad' => '4 años', 'estado' => 'Disponible'],
            ['nombre' => 'Nube', 'especie' => 'Gato', 'raza' => 'Angora', 'edad' => '3 años', 'estado' => 'Disponible'],
        ];

        // Filtro (RF08) sobre el arreglo estático, sin consultas a BD.
        $especie = $request->query('especie');
        if ($especie) {
            $mascotas = array_values(array_filter($mascotas, fn ($m) => $m['especie'] === $especie));
        }

        return view('adoptante.catalogo.index', compact('mascotas', 'especie'));
    }
}
