<?php

use App\Models\Setting;
use App\Support\SiteCache;
use Illuminate\Database\Migrations\Migration;

/* "عايز تدرّس إيه؟" in the instructor form: fewer, broader choices (anything else goes in the "Others" field). */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'forms')->where('key', 'instructor_topics')
            ->get()->each(fn (Setting $s) => $s->update(['value' => json_encode(['Linux', 'DevOps', 'CKA', 'AWS', 'Azure', 'GCP', 'Python'])]));

        app(SiteCache::class)->flush();
    }

    public function down(): void
    {
        Setting::where('group', 'forms')->where('key', 'instructor_topics')
            ->get()->each(fn (Setting $s) => $s->update(['value' => json_encode(['Linux', 'Docker', 'Kubernetes', 'Terraform', 'Ansible', 'AWS', 'Azure', 'GCP', 'CI/CD', 'Observability', 'DevSecOps', 'Python'])]));

        app(SiteCache::class)->flush();
    }
};
