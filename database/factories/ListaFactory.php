<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Local;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lista>
 */
class ListaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'name'=> fake()->name() , 
        'skill'=> fake()->numberBetween(0, 100), 
        'bio' => fake()->realText(500),
        'local_id' => Local::inRandomOrder()->first()->id,
        
        ];
    }
}
