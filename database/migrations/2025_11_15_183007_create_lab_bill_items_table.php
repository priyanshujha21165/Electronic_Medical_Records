<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('lab_bill_items', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('lab_bill_id');
        $table->unsignedBigInteger('lab_test_id')->nullable();

        $table->string('test_name');
        $table->decimal('test_price', 10, 2);
        $table->integer('quantity')->default(1);
        $table->decimal('line_total', 10, 2);

        $table->timestamps();

        $table->foreign('lab_bill_id')->references('id')->on('lab_bills')->onDelete('cascade');
        $table->foreign('lab_test_id')->references('id')->on('lab_tests')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_bill_items');
    }
};
