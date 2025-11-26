<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ContentBlock;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory(2)->create()->each(function (User $user) {
            News::factory(5)->create(['user_id' => $user->id])->each(function (News $news) {
                ContentBlock::factory(2)->create(['news_id' => $news->id]);
            });
        });
    }
}
