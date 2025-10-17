<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();

            // 🔹 FIX: patient_id must match patients.patient_id (string)
            $table->string('patient_id', 20);
            $table->foreign('patient_id')
                  ->references('patient_id')
                  ->on('patients')
                  ->cascadeOnDelete();

            // 🔹 Optionally link doctor too (if needed)
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')
                  ->references('id')
                  ->on('doctors')
                  ->nullOnDelete();

            $table->date('date_issued')->default(now());
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
