<?php

namespace Database\Seeders;

use App\Models\Client;
use Database\Seeders\Concerns\LoadsSeedData;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    use LoadsSeedData;

    public function run(): void
    {
        foreach ($this->data('clients') as $row) {
            Client::updateOrCreate(['logo' => $row['logo']], $row);
        }
    }
}
