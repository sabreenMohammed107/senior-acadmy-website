<?php

namespace Database\Seeders;

use App\Models\SocialPost;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/* Official Facebook posts linked as proof (SD.contact.fbPosts). */
class SocialPostSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        foreach ($this->data('social_posts') as $row) {
            SocialPost::updateOrCreate(['url' => $row['url']], $row);
        }
    }
}
