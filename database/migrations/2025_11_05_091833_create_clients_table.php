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
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->string('client_code')->unique();      // e.g., H-0042
        $table->string('name');                        // St. Jude's Hospital
        $table->enum('vertical', ['Hospital','Pharmacy','Clinic','Both'])->default('Hospital');
        $table->string('contact_person')->nullable();
        $table->string('contact_email')->nullable();
        $table->string('contact_phone')->nullable();
        $table->enum('status', ['ACTIVE','PENDING','DEACTIVATED','SUSPENDED'])->default('PENDING');
        $table->unsignedBigInteger('account_manager_id')->nullable(); // users.id
        $table->timestamps();

        $table->foreign('account_manager_id')->references('id')->on('users')->nullOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
