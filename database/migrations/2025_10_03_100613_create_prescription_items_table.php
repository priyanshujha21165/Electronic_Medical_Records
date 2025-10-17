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
       Schema::create('prescription_items', function (Blueprint $table) {
    $table->id();
    $table->foreignId('prescription_id')->constrained()->cascadeOnDelete();
    $table->foreignId('medicine_id')->nullable()->constrained()->nullOnDelete();
    $table->string('medicine_name'); // fallback text if not in catalog
    $table->string('dosage')->nullable();   // e.g. 500mg
    $table->string('frequency')->nullable(); // e.g. 1-0-1
    $table->string('duration')->nullable(); // e.g. 5 days
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
