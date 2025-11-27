<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Platform;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = [
            ['name' => 'Instagram'],
            ['name' => 'TikTok'],
            ['name' => 'YouTube'],
            ['name' => 'Facebook'],
            ['name' => 'Twitter'],
        ];

        foreach ($platforms as $platform) {
            Platform::create($platform);
        }
    }
}

