<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Price;

class PriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'description' => 'Perfect for trying out the platform with a handful of courses.',
                'deration' => 4,
                'price' => 49.99,
                'course_limit' => 2,
            ],
            [
                'name' => 'Professional',
                'description' => 'Access more content and premium support for serious learners.',
                'deration' => 12,
                'price' => 129.00,
                'course_limit' => 5,
            ],
            [
                'name' => 'Enterprise',
                'description' => 'Unlimited learning for teams with dedicated success managers.',
                'deration' => 24,
                'price' => 299.00,
                'course_limit' => 999,
            ],
        ];

        foreach ($plans as $plan) {
            Price::create($plan);
        }
    }
}
