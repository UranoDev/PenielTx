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
        Schema::create('creed_bible_verse', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creed_id')->constrained('creeds')->onDelete('cascade');
            $table->foreignId('bible_verse_id')->constrained('bible_verses')->onDelete('cascade');
            $table->timestamps();

            // Unique index to prevent duplicates
            $table->unique(['creed_id', 'bible_verse_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creed_bible_verse');
    }
};
