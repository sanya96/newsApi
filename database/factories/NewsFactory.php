<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NewsFactory extends Factory
{
    protected $model = News::class;

    public function definition(): array {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence,
            'short_description' => $this->faker->text(200),
            'image' => null,
            'is_published' => $this->faker->boolean,
            'published_at' => now(),
        ];
    }
}
