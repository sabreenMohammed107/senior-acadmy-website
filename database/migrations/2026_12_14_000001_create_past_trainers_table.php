<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Past trainers for "إيدين علّمت في سينيور على مر السنين" on the about page: a photo, the track
 * they taught and a LinkedIn link each, in place of the strip of "[اسم] · track" placeholders.
 * Fills the 56 trainers from the corporate profile here, since the deploy runs migrate but not
 * seeders, and drops the "about.past_trainer_tracks" setting the strip was built from.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('past_trainers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('track')->nullable();
            $table->string('image')->nullable();
            $table->string('linkedin')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        foreach (require database_path('seeders/data/past_trainers.php') as $i => $row) {
            DB::table('past_trainers')->insert([
                ...$row,
                'sort_order' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('settings')->where('group', 'about')->where('key', 'past_trainer_tracks')->delete();
    }

    public function down(): void
    {
        Schema::dropIfExists('past_trainers');

        DB::table('settings')->insertOrIgnore([
            'group' => 'about', 'key' => 'past_trainer_tracks', 'type' => 'json', 'label' => 'تراكات المدربين السابقين',
            'value' => json_encode(['Java', 'Oracle', '.NET', 'CCNA', 'Frontend', 'Flutter', 'PHP', 'MCSA', 'Hacking', 'Python']),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
};
