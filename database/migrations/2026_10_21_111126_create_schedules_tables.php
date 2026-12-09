<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('subject_name');
            $table->string('section');
            $table->string('day');
            $table->string('year_level');
            $table->string('course');
            $table->string('start_time');
            $table->string('end_time');
            $table->string('room');
            $table->unsignedBigInteger('teacher_id');
            $table->integer('student_count');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules_tables');
    }
};
