<?php

namespace Database\Factories;

use App\Models\Cloth;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cloth>
 */
class ClothFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pakaian' => fake()->word() . ' Shirt', 
            'ukuran' => fake()->randomElement(['S', 'M', 'L', 'XL']), 
            'stok' => fake()->numberBetween(1, 50),
            'harga' => fake()->numberBetween(50000, 300000), 
        ];
    }
}
