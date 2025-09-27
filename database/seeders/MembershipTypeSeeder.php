<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MembershipType;

class MembershipTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Type A',
                'max_articles' => 3,
                'max_videos' => 3,
                'price' => 0,
                'description' => 'Basic membership - 3 articles and 3 videos access'
            ],
            [
                'name' => 'Type B',
                'max_articles' => 10,
                'max_videos' => 10,
                'price' => 50.00,
                'description' => 'Standard membership - 10 articles and 10 videos access'
            ],
            [
                'name' => 'Type C',
                'max_articles' => -1,
                'max_videos' => -1,
                'price' => 100.00,
                'description' => 'Premium membership - Unlimited articles and videos access'
            ]
        ];

        foreach ($types as $type) {
            MembershipType::create($type);
        }
    }
}
