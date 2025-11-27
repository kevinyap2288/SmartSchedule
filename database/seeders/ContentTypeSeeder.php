<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContentType;

class ContentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['type_name' => 'Video Pendek', 'description' => 'Short video content'],
            ['type_name' => 'Reels', 'description' => 'Instagram/TikTok reels'],
            ['type_name' => 'Foto', 'description' => 'Photo posts'],
            ['type_name' => 'Story', 'description' => 'Stories (24h content)'],
            ['type_name' => 'Live', 'description' => 'Live streaming'],
            ['type_name' => 'IGTV', 'description' => 'Long-form video'],
        ];

        foreach ($types as $type) {
            ContentType::create($type);
        }
    }
}

