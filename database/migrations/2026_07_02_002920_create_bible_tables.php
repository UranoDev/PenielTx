<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bible_versions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index();
            $table->string('name');
            $table->string('api_id')->nullable()->index(); // ID on api.bible
            $table->timestamps();
        });

        Schema::create('bible_books', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->index(); // GEN, JHN
            $table->string('name');
            $table->string('abbreviation')->nullable(); // Gn, Jn
            $table->string('testament')->default('old'); // old, new
            $table->integer('order')->index(); // 1 to 66
            $table->timestamps();
        });

        Schema::create('bible_verses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('version_id')->constrained('bible_versions')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('bible_books')->onDelete('cascade');
            $table->integer('chapter')->index();
            $table->integer('number')->index();
            $table->text('content');
            $table->timestamps();

            // Composite index for ultra fast retrieval
            $table->unique(['version_id', 'book_id', 'chapter', 'number'], 'verses_composite_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bible_verses');
        Schema::dropIfExists('bible_books');
        Schema::dropIfExists('bible_versions');
    }
};
