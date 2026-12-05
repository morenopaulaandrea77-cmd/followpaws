<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\User;
use App\Models\Vacuna;
use Illuminate\Database\Seeder;

// Se puede ejecutar varias veces sin duplicar datos:
// php artisan db:seed --class=FollowPawsDemoSeeder
class FollowPawsDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario del botón "Demo" de Flutter (tutor@followpaws)
        // y el de la web (tutor@followpaws.com), ambos con la misma clave
        foreach (['tutor@followpaws', 'tutor@followpaws.com'] as $correo) {
            User::updateOrCreate(
                ['email' => $correo],
                ['name' => 'Laura Gómez', 'password' => 'paws2026']
            );
        }

        $vacunas = [
            ['Max',  'Rabia',           '2025-11-20', '2026-11-20', 'Al día'],
            ['Max',  'Bordetella',      '2025-10-21', '2026-10-01', 'Vencida'],
            ['Luna', 'Leucemia felina', '2025-10-16', '2026-10-16', 'Por renovar'],
            ['Coco', 'Mixomatosis',     '2026-07-10', '2027-07-10', 'Al día'],
        ];
        foreach ($vacunas as [$mascota, $vacuna, $ultima, $proxima, $estado]) {
            Vacuna::firstOrCreate(
                ['mascota_nombre' => $mascota, 'vacuna' => $vacuna],
                ['ultima_aplicacion' => $ultima, 'proxima_dosis' => $proxima, 'estado' => $estado]
            );
        }

        Cita::firstOrCreate(
            ['mascota_nombre' => 'Max', 'fecha' => '2026-12-15', 'hora' => '09:30'],
            ['motivo' => 'Control general', 'veterinario' => 'Dra. Sofía Rivas', 'estado' => 'Confirmada']
        );
    }
}
