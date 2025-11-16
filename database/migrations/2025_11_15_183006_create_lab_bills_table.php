

<!-- use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema; --> -->

// return new class extends Migration
{
    /**
     * Run the migrations.
     */
//    public function up()
// {
//     Schema::create('lab_bills', function (Blueprint $table) {
//         $table->id();
//         $table->string('bill_no')->unique();
//         $table->unsignedBigInteger('patient_id')->nullable();
//         $table->string('patient_name')->nullable();

//         $table->decimal('total_amount', 10, 2)->default(0);
//         $table->decimal('discount_amount', 10, 2)->default(0);
//         $table->decimal('net_amount', 10, 2)->default(0);

//         $table->string('status')->default('Generated'); // Generated / Cancelled

//         $table->unsignedBigInteger('generated_by')->nullable();
//         $table->unsignedBigInteger('cancelled_by')->nullable();
//         $table->timestamp('cancelled_at')->nullable();

//         $table->timestamps();

//         $table->foreign('patient_id')->references('id')->on('patients')->onDelete('set null');
//         $table->foreign('generated_by')->references('id')->on('users')->onDelete('set null');
//         $table->foreign('cancelled_by')->references('id')->on('users')->onDelete('set null');
//     });
// }


    /**
     * Reverse the migrations.
     */
//     public function down(): void
//     {
//         Schema::dropIfExists('lab_bills');
//     }
// }; -->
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
        // ✅ CASE 1: Fresh DB (no lab_bills table yet) → create with full structure
        if (!Schema::hasTable('lab_bills')) {
            Schema::create('lab_bills', function (Blueprint $table) {
                $table->id();

                // Basic bill info
                $table->string('bill_no')->unique();

                // Link to patients table (numeric ID FK)
                $table->unsignedBigInteger('patient_id')->nullable();
                $table->string('patient_name')->nullable();

                // 🔹 New fields you are using in controller
                $table->dateTime('billing_date')->nullable();
                $table->string('payment_mode', 50)->default('Cash');

                // Amounts
                $table->decimal('total_amount', 10, 2)->default(0);
                $table->decimal('discount_amount', 10, 2)->default(0);

                // Final amount after discount
                $table->decimal('final_amount', 10, 2)->default(0);

                // Store selected tests (from admin lab tests) as JSON
                $table->json('tests_json')->nullable();

                // Optional notes
                $table->text('notes')->nullable();

                // Status fields
                $table->string('status')->default('Generated');
                $table->unsignedBigInteger('generated_by')->nullable();
                $table->unsignedBigInteger('cancelled_by')->nullable();
                $table->timestamp('cancelled_at')->nullable();

                $table->timestamps();

                // Foreign keys (optional but good)
                $table->foreign('patient_id')
                    ->references('id')
                    ->on('patients')
                    ->nullOnDelete();

                $table->foreign('generated_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->foreign('cancelled_by')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();
            });

            return;
        }

        // ✅ CASE 2: Table already exists (your case) → just ADD missing columns
        Schema::table('lab_bills', function (Blueprint $table) {
            // Add only if not already present (safe to re-run)
            if (!Schema::hasColumn('lab_bills', 'billing_date')) {
                $table->dateTime('billing_date')
                    ->nullable()
                    ->after('patient_name');
            }

            if (!Schema::hasColumn('lab_bills', 'payment_mode')) {
                $table->string('payment_mode', 50)
                    ->default('Cash')
                    ->after('billing_date');
            }

            if (!Schema::hasColumn('lab_bills', 'final_amount')) {
                // If you had net_amount earlier, we keep it and just add this
                $table->decimal('final_amount', 10, 2)
                    ->default(0)
                    ->after('discount_amount');
            }

            if (!Schema::hasColumn('lab_bills', 'tests_json')) {
                $table->json('tests_json')
                    ->nullable()
                    ->after('final_amount');
            }

            if (!Schema::hasColumn('lab_bills', 'notes')) {
                $table->text('notes')
                    ->nullable()
                    ->after('tests_json');
            }

            if (!Schema::hasColumn('lab_bills', 'status')) {
                $table->string('status')
                    ->default('Generated')
                    ->after('notes');
            }

            if (!Schema::hasColumn('lab_bills', 'generated_by')) {
                $table->unsignedBigInteger('generated_by')
                    ->nullable()
                    ->after('status');
            }

            if (!Schema::hasColumn('lab_bills', 'cancelled_by')) {
                $table->unsignedBigInteger('cancelled_by')
                    ->nullable()
                    ->after('generated_by');
            }

            if (!Schema::hasColumn('lab_bills', 'cancelled_at')) {
                $table->timestamp('cancelled_at')
                    ->nullable()
                    ->after('cancelled_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_bills');
    }
};
