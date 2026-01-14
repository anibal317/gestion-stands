<?php

namespace Vendor\GestionStands\Database\Seeders;

use Illuminate\Database\Seeder;
use Vendor\GestionStands\Models\Plano;

class GestionStandsSeeder extends Seeder
{
    public function run()
    {
        if (Plano::count() == 0) {
            Plano::create([
                'nombre' => 'Plano Principal',
                'imagen_url' => '/plano.jpg', // Assuming a default image
                'fecha_creacion' => now(),
                'es_predeterminado' => true,
            ]);
        }
    }
}