<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Plan;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Plan::create([
            'id' => (string) Str::uuid(),
            'name' => 'Trial',
            'price' => 0,
            'max_users' => 2,
            'max_products' => 50,
            'features' => json_encode(['basic_reports' => true])
        ]);

        Plan::create([
            'id' => (string) Str::uuid(),
            'name' => 'Pro',
            'price' => 89.90,
            'max_users' => 5,
            'max_products' => 1000,
            'features' => json_encode(['advanced_reports' => true])
        ]);
    }
}
