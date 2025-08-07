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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('name');
            $table->text('description')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->string('location')->nullable();
            $table->string('organizer')->nullable();
            $table->string('status')->default('scheduled'); // e.g., scheduled, ongoing
            $table->integer('capacity')->nullable(); // Maximum number of attendees
            $table->integer('attendees_count')->default(0); // Current number of attendees
            $table->string('image')->nullable(); // URL or path to an event image
            $table->string('category')->nullable(); // Category of the event, e.g., conference, workshop, webinar
            $table->string('tags')->nullable(); // Comma-separated tags for the event
            $table->boolean('is_public')->default(true); // Whether the event is public or private
            $table->string('created_by')->nullable(); // User ID or name of the creator of the event
            $table->string('updated_by')->nullable(); // User ID or
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
