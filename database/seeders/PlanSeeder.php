<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::updateOrCreate(['slug' => 'free'], [
            'name' => 'Free',
            'limits' => [
                'users' => 5,
                'projects' => 3
            ],
            'price_monthly' => 0
        ]);

        Plan::updateOrCreate(['slug' => 'pro'], [
            'name' => 'Pro',
            'limits' => [
                'users' => 20,
                'projects' => 50
            ],
            'price_monthly' => 2900 // $29.00
        ]);
        
        Plan::updateOrCreate(['slug' => 'enterprise'], [
            'name' => 'Enterprise',
            'limits' => [
                'users' => 9999,
                'projects' => 9999
            ],
            'price_monthly' => 9900 // $99.00
        ]);
    }
}
