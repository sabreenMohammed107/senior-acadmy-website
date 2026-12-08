<?php

namespace Database\Seeders;

use App\Models\PastTrainer;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

/*
 * Past trainers from the corporate profile (data/past_trainers.php). The migration that
 * creates the table fills the same rows; this keeps them right on a fresh seed.
 */
class PastTrainerSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        foreach ($this->data('past_trainers') as $i => $row) {
            PastTrainer::updateOrCreate(['name' => $row['name']], $row + ['sort_order' => $i + 1]);
        }
    }
}
