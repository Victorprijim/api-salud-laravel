<?php

namespace Database\Seeders;

use App\Models\Historial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $medico = User::create([
            'name' => 'Dr. Carlos Mendoza Ruiz',
            'email' => 'carlos.mendoza@salud.es',
            'password' => 'password123',
            'rol' => 'medico',
            'peso' => null,
            'altura' => null,
            'alergias' => null,
        ]);

        $ana = User::create([
            'name' => 'Ana Gómez Pérez',
            'email' => 'ana.gomez@correo.es',
            'password' => 'password123',
            'rol' => 'paciente',
            'peso' => 62.50,
            'altura' => 1.65,
            'alergias' => 'Penicilina, polen',
        ]);

        $luis = User::create([
            'name' => 'Luis Fernández Soto',
            'email' => 'luis.fernandez@correo.es',
            'password' => 'password123',
            'rol' => 'paciente',
            'peso' => 81.00,
            'altura' => 1.78,
            'alergias' => 'Ácaros del polvo',
        ]);

        Historial::create([
            'paciente_id' => $ana->id,
            'medico_id' => $medico->id,
            'fecha' => '2025-03-12',
            'diagnostico' => 'Faringitis aguda',
            'tratamiento' => 'Ibuprofeno 400 mg cada 8 horas durante 5 días y reposo vocal.',
            'observaciones' => 'Evitar antibióticos betalactámicos por alergia a la penicilina.',
        ]);

        Historial::create([
            'paciente_id' => $ana->id,
            'medico_id' => $medico->id,
            'fecha' => '2025-09-04',
            'diagnostico' => 'Rinitis alérgica estacional',
            'tratamiento' => 'Cetirizina 10 mg al día y lavados nasales con suero fisiológico.',
            'observaciones' => 'Síntomas coincidentes con la temporada de polen.',
        ]);

        Historial::create([
            'paciente_id' => $luis->id,
            'medico_id' => $medico->id,
            'fecha' => '2025-01-20',
            'diagnostico' => 'Lumbalgia mecánica',
            'tratamiento' => 'Paracetamol 1 g cada 8 horas, calor local y fisioterapia.',
            'observaciones' => 'Revisar postura en el puesto de trabajo.',
        ]);

        Historial::create([
            'paciente_id' => $luis->id,
            'medico_id' => $medico->id,
            'fecha' => '2025-11-10',
            'diagnostico' => 'Hipertensión arterial grado 1',
            'tratamiento' => 'Medidas higiénico-dietéticas y control tensional en domicilio.',
            'observaciones' => 'Citar de nuevo en 4 semanas para reevaluar cifras.',
        ]);
    }
}
