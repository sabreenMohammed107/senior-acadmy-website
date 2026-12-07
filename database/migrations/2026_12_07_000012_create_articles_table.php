<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('tag', 50)->nullable();
            $table->string('icon', 50)->nullable();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->json('body'); // paragraphs
            $table->longText('code_snippet')->nullable();
            $table->string('cover_image')->nullable();
            $table->unsignedSmallInteger('read_minutes')->nullable();
            $table->date('published_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
