<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // di sinilah tempat untuk membuat post dummy
        return [
            //
            'title' => fake()->sentence(), 
            // default untuk sentence itu 6 kata, kalau mau isi bisa diisi angka di functionnya, tapi itu tidak pasti. bisa lebih atau kurang dari banyaknya kata. kalau ingin pasti kita bisa isikan di dalam parameter sentence itu banyak kata dan false
            'author_id' => User::factory(),
            'description' => fake()->text()

        ];
    }
}
