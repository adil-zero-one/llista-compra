<?php

namespace Database\Seeders;

use App\Models\Lista;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ListaSeeder extends Seeder
{
    private $arrayListas = array();
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->arrayListas as $lista) {
            $l = new Lista;
            $l->nombre = $lista['nombre'];
            $l->save();
        }
    }
}
