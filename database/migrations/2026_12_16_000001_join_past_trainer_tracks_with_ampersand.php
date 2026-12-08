<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Past trainers' courses read "Java & Android" rather than "Java و Android".
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('past_trainers')->where('track', 'like', '% و %')
            ->update(['track' => DB::raw("REPLACE(track, ' و ', ' & ')"), 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('past_trainers')->where('track', 'like', '% & %')
            ->update(['track' => DB::raw("REPLACE(track, ' & ', ' و ')"), 'updated_at' => now()]);
    }
};
