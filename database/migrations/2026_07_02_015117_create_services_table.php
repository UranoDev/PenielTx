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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->json('schedule_days'); // Array of days of week, e.g., ["Tuesday", "Friday"]
            $table->time('schedule_time'); // Start time, e.g., 10:00:00
            $table->time('schedule_end_time')->nullable(); // End time, e.g., 12:00:00
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
