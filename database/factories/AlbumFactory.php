<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Album>
 */
class AlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucwords($this->faker->words(3, true)),
            'artist_id' => \App\Models\Artist::factory(),
            'genre_id' => \App\Models\Genre::factory(),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 9, 50),
            'release_date' => $this->faker->date(),
            'cover_image' => null,
        ];
    }
}
