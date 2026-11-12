<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Usuarios y datos de PRUEBA. */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@adopcion.test'], [
            'name' => 'Administrador Refugio',
            'password' => Hash::make('Admin12345'),
            'role' => User::ROL_ADMIN,
        ]);

        User::updateOrCreate(['email' => 'adoptante@adopcion.test'], [
            'name' => 'Ana Adoptante',
            'password' => Hash::make('Adoptante12345'),
            'role' => User::ROL_ADOPTANTE,
        ]);

        $this->call(MascotaSeeder::class);
    }
}
