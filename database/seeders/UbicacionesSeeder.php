<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pais;
use App\Models\Departamento;

class UbicacionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear País: Honduras
        $honduras = Pais::firstOrCreate(
            ['nombre' => 'Honduras']
        );

        $departamentos = [
            'Atlántida',
            'Choluteca',
            'Colón',
            'Comayagua',
            'Copán',
            'Cortés',
            'El Paraíso',
            'Francisco Morazán',
            'Gracias a Dios',
            'Intibucá',
            'Islas de la Bahía',
            'La Paz',
            'Lempira',
            'Ocotepeque',
            'Olancho',
            'Santa Bárbara',
            'Valle',
            'Yoro',
        ];

        foreach ($departamentos as $nombre) {
            Departamento::firstOrCreate([
                'pais_id' => $honduras->id,
                'nombre' => $nombre
            ]);
        }
    }
}
