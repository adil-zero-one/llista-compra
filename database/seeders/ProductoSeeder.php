<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $ArrayProductos = array(
            'Carne' => array(
                'Pollo entero',
                'Pechuga de pollo',
                'Muslos de pollo',
                'Alitas de pollo',
                'Contramuslos de pollo',
                'Pavo',
                'Pechuga de pavo',
                'Carne picada de ternera',
                'Filete de ternera',
                'Entrecot de ternera',
                'Solomillo de ternera',
                'Costilla de ternera',
                'Carne picada de cerdo',
                'Lomo de cerdo',
                'Chuletas de cerdo',
                'Costillas de cerdo',
                'Solomillo de cerdo',
                'Secreto de cerdo',
                'Hamburguesa de ternera',
                'Hamburguesa de pollo',
                'Salchichas frescas',
                'Longaniza fresca',
                'Conejo troceado',
                'Cordero',
                'Carne para guisar'
            ),

            'Fruta' => array(
                'Manzana roja',
                'Manzana verde',
                'Pera conferencia',
                'Plátano',
                'Naranja',
                'Mandarina',
                'Limón',
                'Lima',
                'Pomelo',
                'Fresas',
                'Frambuesas',
                'Arándanos',
                'Moras',
                'Uvas blancas',
                'Uvas negras',
                'Melocotón',
                'Nectarina',
                'Paraguayo',
                'Albaricoque',
                'Ciruela roja',
                'Ciruela amarilla',
                'Kiwi verde',
                'Kiwi amarillo',
                'Piña',
                'Mango'
            ),

            'Lacteos' => array(
                'Leche entera',
                'Leche semidesnatada',
                'Leche desnatada',
                'Leche sin lactosa',
                'Leche de cabra',
                'Yogur natural',
                'Yogur griego natural',
                'Yogur de fresa',
                'Yogur de limón',
                'Yogur de vainilla',
                'Yogur de melocotón',
                'Queso fresco',
                'Queso mozzarella',
                'Queso cheddar',
                'Queso gouda',
                'Queso emmental',
                'Queso curado',
                'Queso semicurado',
                'Queso de cabra',
                'Queso azul',
                'Requesón',
                'Mantequilla',
                'Nata para cocinar',
                'Nata para montar',
                'Kéfir natural'
            ),

            'Verdura' => array(
                'Tomate pera',
                'Tomate cherry',
                'Tomate rama',
                'Lechuga romana',
                'Lechuga iceberg',
                'Espinacas',
                'Acelgas',
                'Acelgas rojas',
                'Brócoli',
                'Coliflor',
                'Zanahoria',
                'Patata',
                'Boniato',
                'Cebolla blanca',
                'Cebolla morada',
                'Ajo',
                'Puerro',
                'Calabacín',
                'Berenjena',
                'Pepino',
                'Pimiento rojo',
                'Pimiento verde',
                'Pimiento amarillo',
                'Calabaza',
                'Champiñones'
            ),

            'Bebida' => array(
                'Agua mineral',
                'Agua con gas',
                'Agua con limón',
                'Refresco de cola',
                'Refresco de naranja',
                'Refresco de limón',
                'Tónica',
                'Bebida isotónica',
                'Zumo de naranja',
                'Zumo de manzana',
                'Zumo de piña',
                'Zumo de melocotón',
                'Néctar de pera',
                'Té frío de limón',
                'Té frío de melocotón',
                'Bebida de avena',
                'Bebida de soja',
                'Bebida de almendra',
                'Bebida de arroz',
                'Café frío',
                'Limonada',
                'Horchata',
                'Bebida de cacao',
                'Mosto de uva',
                'Bebida energética'
            ),

            'Pescado' => array(
                'Salmón',
                'Merluza',
                'Bacalao',
                'Atún',
                'Dorada',
                'Lubina',
                'Trucha',
                'Sardinas',
                'Boquerones',
                'Caballa',
                'Jurel',
                'Lenguado',
                'Rape',
                'Rodaballo',
                'Corvina',
                'Filetes de panga',
                'Sepia',
                'Calamar',
                'Pulpo',
                'Gambas',
                'Langostinos',
                'Mejillones',
                'Almejas',
                'Berberechos',
                'Surimi'
            ),

            'Frutos secos' => array(
                'Almendras naturales',
                'Almendras tostadas',
                'Almendras saladas',
                'Nueces peladas',
                'Nueces con cáscara',
                'Avellanas naturales',
                'Avellanas tostadas',
                'Pistachos naturales',
                'Pistachos tostados',
                'Anacardos naturales',
                'Anacardos tostados',
                'Cacahuetes naturales',
                'Cacahuetes salados',
                'Cacahuetes tostados',
                'Nueces de macadamia',
                'Nueces pecanas',
                'Nueces de Brasil',
                'Piñones',
                'Castañas',
                'Pipas de girasol',
                'Pipas de calabaza',
                'Mezcla de frutos secos',
                'Cóctel de frutos secos',
                'Mix de frutos secos y pasas',
                'Coco deshidratado'
            ),

            'Cereales' => array(
                'Copos de avena',
                'Muesli natural',
                'Muesli con chocolate',
                'Muesli con frutas',
                'Cereales de maíz',
                'Copos de maíz',
                'Cereales integrales',
                'Cereales de chocolate',
                'Cereales de miel',
                'Granola natural',
                'Granola con frutos rojos',
                'Granola con chocolate',
                'Arroz inflado',
                'Trigo inflado',
                'Salvado de avena',
                'Salvado de trigo',
                'Harina de avena',
                'Harina de maíz',
                'Harina integral',
                'Sémola de trigo',
                'Cuscús',
                'Quinoa',
                'Arroz integral',
                'Copos de centeno',
                'Cereales con frutos secos'
            )
        );

        foreach ($ArrayProductos as $nombreCategoria => $productosBase) {
            $categoria = Categoria::where(
                'nombre',
                $nombreCategoria
            )->first();

            if (!$categoria) {
                throw new RuntimeException(
                    "No existe la categoria: " . $nombreCategoria
                );
            }

            foreach ($productosBase as $productoBase) {
                $nombreProducto = $productoBase;
                Producto::firstOrCreate(
                    array(
                        'nombre' => $nombreProducto,
                        'categoria_id' => $categoria->id
                    )
                );
            }
        }
    }
}
