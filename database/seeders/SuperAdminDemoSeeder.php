<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use App\Models\{Plan, Client, Subscription, ActivityLog};
use Carbon\Carbon;

class SuperAdminDemoSeeder extends Seeder
{
    public function run(): void
    {
        // --- 0) Ensure tables/columns exist (safety fallback if migrations weren't correct) ---
        $this->ensurePlansTable();
        $this->ensureClientsTable();
        $this->ensureSubscriptionsTable();
        $this->ensureActivityLogsTable();

        // --- 1) Seed data ---
        DB::transaction(function () {
            $standard = Plan::updateOrCreate(['name' => 'Standard'], [
                'price_monthly' => 49,
                'max_users'     => 10,
                'features'      => ['patients','appointments','billing'],
                'is_active'     => true,
            ]);

            $premium = Plan::updateOrCreate(['name' => 'Premium'], [
                'price_monthly' => 99,
                'max_users'     => 30,
                'features'      => ['patients','appointments','billing','pharmacy','labs'],
                'is_active'     => true,
            ]);

            $c1 = Client::updateOrCreate(['client_code' => 'H-0042'], [
                'name'           => "St. Jude's Hospital",
                'vertical'       => 'Hospital',
                'status'         => 'ACTIVE',
                'contact_person' => 'Admin',
            ]);

            $c2 = Client::updateOrCreate(['client_code' => 'P-1001'], [
                'name'     => "Quick-Serve Pharmacy",
                'vertical' => 'Pharmacy',
                'status'   => 'ACTIVE',
            ]);

            $c3 = Client::updateOrCreate(['client_code' => 'C-2201'], [
                'name'     => "Regional Clinic",
                'vertical' => 'Both',
                'status'   => 'PENDING',
            ]);

            Subscription::updateOrCreate(['client_id' => $c1->id], [
                'plan_id'      => $premium->id,
                'start_date'   => Carbon::now()->subMonths(5)->toDateString(),
                'renewal_date' => Carbon::now()->addMonths(7)->toDateString(),
                'status'       => 'ACTIVE',
            ]);

            Subscription::updateOrCreate(['client_id' => $c2->id], [
                'plan_id'      => $standard->id,
                'start_date'   => Carbon::now()->subMonths(10)->toDateString(),
                'renewal_date' => Carbon::now()->addDays(25)->toDateString(),
                'status'       => 'RENEWAL_DUE',
            ]);

            Subscription::updateOrCreate(['client_id' => $c3->id], [
                'plan_id'      => $standard->id,
                'start_date'   => Carbon::now()->toDateString(),
                'renewal_date' => Carbon::now()->addYear()->toDateString(),
                'status'       => 'PENDING_APPROVAL',
            ]);

            ActivityLog::create([
                'client_id' => $c1->id,
                'user_id'   => null,
                'action'    => 'Subscription Renewed',
                'meta'      => ['plan' => 'Premium', 'renewal_date' => Carbon::now()->addMonths(7)->toDateString()],
            ]);
        });
    }

    // ------------------------ Helpers to ensure schema exists ------------------------

    protected function ensurePlansTable(): void
    {
        if (!Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->decimal('price_monthly', 10, 2)->default(0);
                $table->integer('max_users')->default(5);
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
            return;
        }

        // Add any missing columns (don’t break if already there)
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'name'))         $table->string('name')->unique()->after('id');
            if (!Schema::hasColumn('plans', 'price_monthly'))$table->decimal('price_monthly',10,2)->default(0);
            if (!Schema::hasColumn('plans', 'max_users'))    $table->integer('max_users')->default(5);
            if (!Schema::hasColumn('plans', 'features'))     $table->json('features')->nullable();
            if (!Schema::hasColumn('plans', 'is_active'))    $table->boolean('is_active')->default(true);
            if (!Schema::hasColumn('plans', 'created_at'))   $table->timestamps();
        });
    }

    protected function ensureClientsTable(): void
    {
        if (!Schema::hasTable('clients')) {
            Schema::create('clients', function (Blueprint $table) {
                $table->id();
                $table->string('client_code')->unique();
                $table->string('name');
                $table->enum('vertical', ['Hospital','Pharmacy','Clinic','Both'])->default('Hospital');
                $table->string('contact_person')->nullable();
                $table->string('contact_email')->nullable();
                $table->string('contact_phone')->nullable();
                $table->enum('status', ['ACTIVE','PENDING','DEACTIVATED','SUSPENDED'])->default('PENDING');
                $table->unsignedBigInteger('account_manager_id')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'client_code'))        $table->string('client_code')->unique();
            if (!Schema::hasColumn('clients', 'name'))               $table->string('name');
            if (!Schema::hasColumn('clients', 'vertical'))           $table->enum('vertical',['Hospital','Pharmacy','Clinic','Both'])->default('Hospital');
            if (!Schema::hasColumn('clients', 'contact_person'))     $table->string('contact_person')->nullable();
            if (!Schema::hasColumn('clients', 'contact_email'))      $table->string('contact_email')->nullable();
            if (!Schema::hasColumn('clients', 'contact_phone'))      $table->string('contact_phone')->nullable();
            if (!Schema::hasColumn('clients', 'status'))             $table->enum('status',['ACTIVE','PENDING','DEACTIVATED','SUSPENDED'])->default('PENDING');
            if (!Schema::hasColumn('clients', 'account_manager_id')) $table->unsignedBigInteger('account_manager_id')->nullable();
            if (!Schema::hasColumn('clients', 'created_at'))         $table->timestamps();
        });
    }

    protected function ensureSubscriptionsTable(): void
    {
        if (!Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id');
                $table->unsignedBigInteger('plan_id');
                $table->date('start_date');
                $table->date('renewal_date');
                $table->enum('status',['ACTIVE','RENEWAL_DUE','PENDING_APPROVAL','DEACTIVATION_REQUESTED','EXPIRED'])->default('PENDING_APPROVAL');
                $table->string('notes')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('subscriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('subscriptions', 'client_id'))    $table->unsignedBigInteger('client_id');
            if (!Schema::hasColumn('subscriptions', 'plan_id'))      $table->unsignedBigInteger('plan_id');
            if (!Schema::hasColumn('subscriptions', 'start_date'))   $table->date('start_date');
            if (!Schema::hasColumn('subscriptions', 'renewal_date')) $table->date('renewal_date');
            if (!Schema::hasColumn('subscriptions', 'status'))       $table->enum('status',['ACTIVE','RENEWAL_DUE','PENDING_APPROVAL','DEACTIVATION_REQUESTED','EXPIRED'])->default('PENDING_APPROVAL');
            if (!Schema::hasColumn('subscriptions', 'notes'))        $table->string('notes')->nullable();
            if (!Schema::hasColumn('subscriptions', 'created_at'))   $table->timestamps();
        });
    }

    protected function ensureActivityLogsTable(): void
    {
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('client_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('action');
                $table->json('meta')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('activity_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('activity_logs', 'client_id'))  $table->unsignedBigInteger('client_id')->nullable();
            if (!Schema::hasColumn('activity_logs', 'user_id'))    $table->unsignedBigInteger('user_id')->nullable();
            if (!Schema::hasColumn('activity_logs', 'action'))     $table->string('action');
            if (!Schema::hasColumn('activity_logs', 'meta'))       $table->json('meta')->nullable();
            if (!Schema::hasColumn('activity_logs', 'created_at')) $table->timestamps();
        });
    }
}
