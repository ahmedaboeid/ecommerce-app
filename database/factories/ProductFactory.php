<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Testing\Fakes\Fake;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>fake()->text(30),
            'descriptian'=>fake()->text(30),
            'price'=>fake()->numberBetween(500,1000),
            'code'=>Fake()->unique()->text(16),
            'image'=>"https://placehold.co/600x400",
            'user_id'=>rand(1,\App\Models\User::count())
        ];
    }
}
