<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedido>
 */
class PedidoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'producto' => fake()->word(),
            'cantidad' => fake()->numberBetween(1, 10),
            'total' => fake()->numberBetween(100, 1000),
            'id_usuario' => fake()->numberBetween(1, 10),
        ];
    }
}
