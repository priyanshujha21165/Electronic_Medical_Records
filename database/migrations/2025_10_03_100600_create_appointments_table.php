<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('patient_id'); // refers to patient.patient_id (PT-0001)
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->string('department')->nullable();
            $table->string('contact')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->string('time_slot')->nullable();
            $table->enum('status', ['Scheduled', 'Completed', 'Canceled'])->default('Scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
