<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* "Our story" timeline on the about page. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeline_events', function (Blueprint $table) {
            $table->id();
            $table->string('number', 5)->nullable();
            $table->string('year_label');
            $table->string('title');
            $table->longText('body'); // paragraphs, may contain <strong>/<a> emphasis
            $table->text('note')->nullable(); // side note ("من دفاترنا")
            $table->json('tags')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_events');
    }
};
