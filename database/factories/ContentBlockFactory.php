<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\ContentBlock;
use App\Models\News;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContentBlockFactory extends Factory
{
    protected $model = ContentBlock::class;

    public function definition(): array {
        $types = ['text','image','text_image_left','text_image_right'];

        return [
            'news_id' => News::factory(),
            'type' => $this->faker->randomElement($types),
            'text' => $this->faker->text(100),
            'image' => null,
            'order' => $this->faker->numberBetween(0,5),
        ];
    }
}
