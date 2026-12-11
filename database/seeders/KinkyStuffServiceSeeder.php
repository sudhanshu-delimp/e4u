<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KinkyStuffServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Urethral play',
            'Sissy play',
            'Westling',
            'Ball busting',
            'Tea bagging',
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                [
                    'category_id' => 2,
                    'name' => $service,
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}