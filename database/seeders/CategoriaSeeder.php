<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arrayCategorias = array(
            array(
                'nombre' => 'Carne',
            ),
            array(
                'nombre' => 'Fruta',
            ),
            array(
                'nombre' => 'Lacteos',
            ),
            array(
                'nombre' => 'Verdura',
            ),
            array(
                'nombre' => 'Bebida',
            ),
            array(
                'nombre' => 'Pescado',
            ),
            array(
                'nombre' => 'Frutos secos'
            ),
            array(
                'nombre' => 'Cereales'
            )
        );
        foreach ($arrayCategorias as $categoria) {
            Categoria::firstOrcreate($categoria);
        }
    }
}
