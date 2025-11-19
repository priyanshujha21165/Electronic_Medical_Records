<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Seed the application's plans table.
     */
    public function run(): void
    {
        // We only use columns we are sure exist: `name`
        // (If you have more columns like `price`, we can add later.)
        $plans = [
            [ 'name' => 'Trial'    ],
            [ 'name' => 'Monthly'  ],
            [ 'name' => 'Quarterly'],
            [ 'name' => 'Yearly'   ],
        ];

        foreach ($plans as $data) {
            // Use name as unique key
            Plan::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }

        $this->command->info('✅ Plans (Trial, Monthly, Quarterly, Yearly) seeded successfully.');
    }
}