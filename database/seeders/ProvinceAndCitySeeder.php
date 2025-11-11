<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

/**
 * Province and City Seeder
 *
 * Seeds provinces and cities from JSON files located in database/data/
 * Files required:
 * - database/data/provinces.json
 * - database/data/cities.json
 */
class ProvinceAndCitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Province and City seeding...');

        DB::beginTransaction();

        try {
            // Seed Provinces
            $this->seedProvinces();

            // Seed Cities
            $this->seedCities();

            DB::commit();

            $this->command->info('✅ Province and City seeding completed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            $this->command->error('❌ Error seeding provinces and cities: ' . $e->getMessage());
            Log::error('Province and City Seeder Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Seed provinces from JSON file
     */
    private function seedProvinces(): void
    {
        $this->command->info('📍 Seeding provinces...');

        $jsonPath = database_path('data/provinces.json');

        // Check if file exists
        if (!File::exists($jsonPath)) {
            throw new \RuntimeException("Provinces JSON file not found at: {$jsonPath}");
        }

        // Load and decode JSON
        $provincesJson = File::get($jsonPath);
        $provinces = json_decode($provincesJson, true);

        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Invalid JSON in provinces file: ' . json_last_error_msg());
        }

        if (empty($provinces) || !is_array($provinces)) {
            throw new \RuntimeException('Provinces JSON is empty or invalid');
        }

        // Prepare data for insertion
        $provincesData = [];
        $now = now();

        foreach ($provinces as $province) {
            // Validate required fields
            if (!isset($province['id'], $province['name'], $province['slug'])) {
                $this->command->warn("⚠️ Skipping invalid province: " . json_encode($province));
                continue;
            }

            $provincesData[] = [
                'id' => $province['id'],
                'name' => $province['name'],
                'slug' => $province['slug'],
                'code' => $province['tel_prefix'] ?? null, // Map tel_prefix to code
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (empty($provincesData)) {
            throw new \RuntimeException('No valid province data to insert');
        }

        // Chunk insert for better performance
        $chunks = array_chunk($provincesData, 50);
        $totalInserted = 0;

        foreach ($chunks as $chunk) {
            Province::insert($chunk);
            $totalInserted += count($chunk);
        }

        $this->command->info("✅ Successfully inserted {$totalInserted} provinces");
    }

    /**
     * Seed cities from JSON file
     */
    private function seedCities(): void
    {
        $this->command->info('🏙️  Seeding cities...');

        $jsonPath = database_path('data/cities.json');

        // Check if file exists
        if (!File::exists($jsonPath)) {
            throw new \RuntimeException("Cities JSON file not found at: {$jsonPath}");
        }

        // Load and decode JSON
        $citiesJson = File::get($jsonPath);
        $cities = json_decode($citiesJson, true);

        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Invalid JSON in cities file: ' . json_last_error_msg());
        }

        if (empty($cities) || !is_array($cities)) {
            throw new \RuntimeException('Cities JSON is empty or invalid');
        }

        // Get all province IDs for validation
        $validProvinceIds = Province::pluck('id')->toArray();

        // Prepare data for insertion
        $citiesData = [];
        $now = now();
        $skippedCount = 0;

        foreach ($cities as $city) {
            // Validate required fields
            if (!isset($city['id'], $city['name'], $city['slug'], $city['province_id'])) {
                $this->command->warn("⚠️ Skipping invalid city: " . json_encode($city));
                $skippedCount++;
                continue;
            }

            // Validate province_id exists
            if (!in_array($city['province_id'], $validProvinceIds)) {
                $this->command->warn("⚠️ Skipping city '{$city['name']}' - Invalid province_id: {$city['province_id']}");
                $skippedCount++;
                continue;
            }

            $citiesData[] = [
                'id' => $city['id'],
                'province_id' => $city['province_id'],
                'name' => $city['name'],
                'slug' => $city['slug'],
                'code' => $city['code'] ?? null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (empty($citiesData)) {
            throw new \RuntimeException('No valid city data to insert');
        }

        // Chunk insert for better performance (cities can be large)
        $chunks = array_chunk($citiesData, 100);
        $totalInserted = 0;

        foreach ($chunks as $index => $chunk) {
            City::insert($chunk);
            $totalInserted += count($chunk);

            // Progress indicator for large datasets
            if (($index + 1) % 10 === 0) {
                $this->command->info("   Processed " . ($index + 1) . " chunks ({$totalInserted} cities)...");
            }
        }

        $this->command->info("✅ Successfully inserted {$totalInserted} cities");

        if ($skippedCount > 0) {
            $this->command->warn("⚠️ Skipped {$skippedCount} invalid city records");
        }
    }
}
