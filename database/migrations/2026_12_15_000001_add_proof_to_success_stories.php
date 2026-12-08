<?php

use App\Models\SuccessStory;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * A success story can carry its proof: the LinkedIn screenshot that shows the job (cropped from the
 * "Success Stories" pages of the DevOps Engineer Diploma 2026 brochure). The About page shows a story
 * only when it has one. Stories that already have a proof keep it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('success_stories', 'proof')) {
            Schema::table('success_stories', function (Blueprint $table) {
                $table->string('proof')->nullable()->after('linkedin');
            });
        }

        foreach (require database_path('seeders/data/success_stories.php') as $row) {
            if (empty($row['proof'])) {
                continue;
            }
            SuccessStory::where('name', $row['name'])->where('company', $row['company'])->whereNull('proof')
                ->get()->each(fn (SuccessStory $s) => $s->update(['proof' => $row['proof']]));
        }

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Schema::table('success_stories', fn (Blueprint $table) => $table->dropColumn('proof'));
    }
};
