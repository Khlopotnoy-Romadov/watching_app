<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'title' => $this->faker->sentence(2),
            'type' => $this->faker->randomElement(['movie', 'series', 'anime']),
            'status' => $this->faker->randomElement(['planned', 'watching', 'completed', 'dropped']),
            'rating' => $this->faker->numberBetween(0, 10),
            'notes' => $this->faker->boolean(30) ? $this->faker->sentence() : null,
            'poster_url' => $this->faker->imageUrl(300, 450),
            'episodes_watched' => function (array $attributes) {
                return $attributes['type'] !== 'movie' 
                    ? $this->faker->numberBetween(0, 50) 
                    : 0;
            },
            'total_episodes' => function (array $attributes) {
                return $attributes['type'] !== 'movie' 
                    ? $this->faker->numberBetween(1, 100) 
                    : null;
            }
        ];
    }
}
