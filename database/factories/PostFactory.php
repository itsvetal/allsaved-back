<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Post\Models\Post;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PostFactory extends Factory
{

    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = FakerFactory::create();
        $thumbnailsPath = storage_path('app/public/thumbnails');
        $staticThumbnails = glob($thumbnailsPath . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        $staticThumbnails = array_map(function ($path) {
            return basename($path);
        }, $staticThumbnails);
        $thumbnailsCount = count($staticThumbnails);

        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(),
            'content' => fake()->paragraph(),
            'thumbnail' => $thumbnailsCount ? $staticThumbnails[$faker->numberBetween(0, $thumbnailsCount - 1)] : '',
        ];
    }
}
