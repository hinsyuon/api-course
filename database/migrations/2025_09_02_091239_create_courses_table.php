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
        Schema::create('schedule_days', function (Blueprint $table) {
            $table->unsignedTinyInteger('id', true)->primary();
            $table->string('name');
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('course_name');
            $table->unsignedTinyInteger('schedule_day_id');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamp('start_date');
            $table->timestamp('end_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            // set up relationship
            $table->foreign('schedule_day_id')->references('id')->on('schedule_days')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
        Schema::dropIfExists('schedule_days');
    }
};
