<?php

namespace Database\Seeders;

use App\Models\Article;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        foreach ($this->data('articles') as $row) {
            Article::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
