<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EscortProfileServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Add new services category-wise here
        $newServices = [
            1 => [
                // 'New service',
            ],
            2 => [
                'Urethral play',
                'Sissy play',
                'Westling',
                'Ball busting',
                'Tea bagging',
            ],
            3 => [
                // 'New service',
            ],
        ];

        // Fetch existing services
        $existingServices = DB::table('services')
            ->whereIn('category_id', [1, 2, 3])
            ->get(['category_id', 'name'])
            ->groupBy('category_id');

        $serviceData = [];

        foreach ([1, 2, 3] as $categoryId) {
            $existing = $existingServices
                ->get($categoryId, collect())
                ->pluck('name')
                ->toArray();

            $serviceData[$categoryId] = array_unique(
                array_merge($existing, $newServices[$categoryId] ?? [])
            );
        }

        DB::table('services')->truncate();

        $insertData = [];

        foreach ($serviceData as $categoryId => $services) {
            foreach ($services as $service) {
                $insertData[] = [
                    'category_id' => $categoryId,
                    'name' => $service,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($insertData, 500) as $chunk) {
            DB::table('services')->insert($chunk);
        }
    }
}
