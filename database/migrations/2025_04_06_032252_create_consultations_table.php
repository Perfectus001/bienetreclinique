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
        //
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->cascadeOnDelete();     
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->text('reason');
            $table->text('Specific_Question')->nullable();
            $table->text('other_concerns')->nullable();
            $table->text('symptoms');
            $table->date('symptom_start_date');
            $table->boolean('sleeps_well')->default(true);
            $table->string('sleep_hours')->nullable();
            $table->enum('consultation_type', ['online','in_person'])->default('online');
            $table->enum('status', ['scheduled','done','canceled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
