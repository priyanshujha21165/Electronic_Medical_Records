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
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->foreignId('plan_id')->constrained()->restrictOnDelete();
        $table->date('start_date');
        $table->date('renewal_date');                // next renewal (YYYY-MM-DD)
        $table->enum('status', ['ACTIVE','RENEWAL_DUE','PENDING_APPROVAL','DEACTIVATION_REQUESTED','EXPIRED'])->default('PENDING_APPROVAL');
        $table->string('notes')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
