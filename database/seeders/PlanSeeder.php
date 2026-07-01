<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Basic',
            'price' => 199,
            'duration' => 30,
            'video_quality' => 'SD',
            'screens' => 1,
            'is_ad_free' => 0,
        ]);

        Plan::create([
            'name' => 'Standard',
            'price' => 499,
            'duration' => 30,
            'video_quality' => 'HD',
            'screens' => 2,
            'is_ad_free' => 1,
        ]);

        Plan::create([
            'name' => 'Premium',
            'price' => 999,
            'duration' => 30,
            'video_quality' => '4K',
            'screens' => 4,
            'is_ad_free' => 1,
        ]);
    }
}
