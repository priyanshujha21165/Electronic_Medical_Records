<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // 🔹 FIXED patient_id foreign key
            $table->string('patient_id', 20)->nullable();
            $table->foreign('patient_id')
                  ->references('patient_id')
                  ->on('patients')
                  ->nullOnDelete();  // previously "on delete set null"

            // 🔹 Optional: link to doctor if your design needs it
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->foreign('doctor_id')
                  ->references('id')
                  ->on('doctors')
                  ->nullOnDelete();

            $table->decimal('total_amount', 10, 2)->default(0);
            $table->date('sale_date')->default(now());
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
