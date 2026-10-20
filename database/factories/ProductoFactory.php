<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;
use FakerRestaurant\Restaurant\es_PE\Restaurant;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       return [
/*            'nombre' => ($this->faker->randomElement([
                $this->faker->vegetableName(),
                $this->faker->fruitName(),
                $this->faker->meatName(),
                $this->faker->dairyName(),
                $this->faker->beverageName(),
                $this->faker->sauceName(),
            ])),*/

        ];
    }
}
