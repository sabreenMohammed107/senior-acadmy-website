<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/* The About page calls Eng. Gamal "خبير تطوير قسم الـ DevOps والـ Cloud" instead of "رئيس فريق التدريب". */
return new class extends Migration
{
    public function up(): void
    {
        Setting::where('group', 'about')->where('key', 'lead_eyebrow')->where('value', 'رئيس فريق التدريب')
            ->get()->each(fn (Setting $s) => $s->update(['value' => 'خبير تطوير قسم الـ DevOps والـ Cloud']));
    }

    public function down(): void
    {
        // content only: nothing to undo
    }
};
