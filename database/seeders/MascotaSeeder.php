<?php

namespace Database\Seeders;

use App\Models\Mascota;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    /** Datos de PRUEBA para demostrar el módulo del adoptante. */
    public function run(): void
    {
        $mascotas = [
            ['Firulais', 'Perro', 'Mestizo', 24, 'Macho', 'Mediano', 'Disponible', 'Juguetón y sociable. Se lleva bien con niños y otros perros.'],
            ['Misu', 'Gato', 'Siamés', 12, 'Hembra', 'Pequeño', 'Disponible', 'Tranquila y cariñosa. Ideal para departamento.'],
            ['Rocky', 'Perro', 'Labrador', 48, 'Macho', 'Grande', 'Disponible', 'Muy activo, necesita paseos diarios. Entrenado para obedecer órdenes básicas.'],
            ['Nube', 'Gato', 'Angora', 36, 'Hembra', 'Pequeño', 'Disponible', 'Pelaje largo y suave. Le gusta dormir en lugares altos.'],
            ['Luna', 'Gato', 'Común europeo', 6, 'Hembra', 'Pequeño', 'Adoptada', 'Gatita curiosa, ya encontró hogar.'],
            ['Toby', 'Perro', 'Beagle', 18, 'Macho', 'Mediano', 'Disponible', 'Curioso y enérgico. Excelente olfato.'],
            ['Canela', 'Perro', 'Cocker Spaniel', 60, 'Hembra', 'Mediano', 'Disponible', 'Dulce y tranquila, perfecta para una familia.'],
            ['Simba', 'Gato', 'Mestizo', 9, 'Macho', 'Pequeño', 'Disponible', 'Cachorro travieso, aprende rápido.'],
            ['Bruno', 'Perro', 'Pastor alemán', 72, 'Macho', 'Grande', 'En proceso', 'Leal y protector. Su adopción está en revisión.'],
            ['Pelusa', 'Otro', 'Conejo enano', 14, 'Hembra', 'Pequeño', 'Disponible', 'Conejita dócil que se deja cargar.'],
        ];

        foreach ($mascotas as [$nombre, $especie, $raza, $edad, $sexo, $tamano, $estado, $descripcion]) {
            Mascota::updateOrCreate(
                ['nombre' => $nombre, 'especie' => $especie],
                [
                    'raza' => $raza, 'edad_meses' => $edad, 'sexo' => $sexo,
                    'tamano' => $tamano, 'estado' => $estado, 'descripcion' => $descripcion,
                ]
            );
        }
    }
}
