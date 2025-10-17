<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id(); // Serial number for bill
            $table->string('bill_no')->unique();

            // ✅ Link to patient (string key)
            $table->string('patient_id');
            $table->foreign('patient_id')->references('patient_id')->on('patients')->cascadeOnDelete();

            // 👤 Store patient details (for reporting)
            $table->string('patient_name');

            // 🩺 Doctor who consulted the patient
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')->references('id')->on('doctors')->nullOnDelete();

            $table->string('doctor_name')->nullable(); // Redundant storage for quick report view

            // 💰 Billing info
            $table->decimal('total_amount', 10, 2);
            $table->decimal('discount', 5, 2)->default(0);
            $table->decimal('final_amount', 10, 2);

            // 💳 Payment mode
            $table->enum('payment_mode', ['Cash', 'Online'])->default('Cash');

            // 🏥 Section (visit type)
            $table->enum('section', ['OPD', 'Emergency'])->default('OPD');

            // 📅 Billing date
            $table->timestamp('billing_date')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
