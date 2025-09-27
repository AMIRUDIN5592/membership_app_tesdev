<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Laravel 10 Complete Tutorial for Beginners',
                'slug' => 'laravel-10-complete-tutorial',
                'description' => 'Learn Laravel 10 from scratch with this comprehensive tutorial. We\'ll cover installation, basic concepts, and build a complete application.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_1',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1800,
                'is_published' => true
            ],
            [
                'title' => 'Database Migrations and Seeding',
                'slug' => 'database-migrations-and-seeding',
                'description' => 'Master Laravel\'s migration system and learn how to seed your database with test data for efficient development.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_2',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1200,
                'is_published' => true
            ],
            [
                'title' => 'Building REST APIs with Laravel',
                'slug' => 'building-rest-apis-with-laravel-video',
                'description' => 'Learn how to build professional REST APIs using Laravel. We\'ll cover authentication, validation, and best practices.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_3',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 2400,
                'is_published' => true
            ],
            [
                'title' => 'Eloquent Relationships Explained',
                'slug' => 'eloquent-relationships-explained',
                'description' => 'Understand Eloquent relationships in depth. Learn about one-to-one, one-to-many, and many-to-many relationships.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_4',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1500,
                'is_published' => true
            ],
            [
                'title' => 'Laravel Authentication System',
                'slug' => 'laravel-authentication-system',
                'description' => 'Learn how to implement authentication in Laravel. We\'ll cover built-in auth, custom auth, and social login integration.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_5',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 2100,
                'is_published' => true
            ],
            [
                'title' => 'Testing Laravel Applications',
                'slug' => 'testing-laravel-applications-video',
                'description' => 'Master testing in Laravel. Learn unit testing, feature testing, and how to write maintainable tests.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_6',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1800,
                'is_published' => true
            ],
            [
                'title' => 'Laravel Deployment Strategies',
                'slug' => 'laravel-deployment-strategies',
                'description' => 'Learn different ways to deploy Laravel applications. From shared hosting to cloud deployment.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_7',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1350,
                'is_published' => true
            ],
            [
                'title' => 'Performance Optimization in Laravel',
                'slug' => 'performance-optimization-in-laravel',
                'description' => 'Learn how to optimize Laravel applications for better performance. Cover caching, query optimization, and more.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_8',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1650,
                'is_published' => true
            ],
            [
                'title' => 'Working with Laravel Queues',
                'slug' => 'working-with-laravel-queues',
                'description' => 'Master Laravel queues for handling background jobs. Learn about different queue drivers and job processing.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_9',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1950,
                'is_published' => true
            ],
            [
                'title' => 'Security Best Practices in Laravel',
                'slug' => 'security-best-practices-in-laravel',
                'description' => 'Learn essential security practices for Laravel applications. Cover common vulnerabilities and how to prevent them.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_10',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 2250,
                'is_published' => true
            ],
            [
                'title' => 'Real-Time Features with Laravel',
                'slug' => 'real-time-features-with-laravel',
                'description' => 'Build real-time features in Laravel using WebSockets. Learn about broadcasting and real-time communication.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_11',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 2700,
                'is_published' => true
            ],
            [
                'title' => 'Advanced Laravel Routing',
                'slug' => 'advanced-laravel-routing',
                'description' => 'Master Laravel routing techniques. Learn about route groups, middleware, and custom route definitions.',
                'video_url' => 'https://www.youtube.com/embed/your_video_id_12',
                'thumbnail_url' => 'https://via.placeholder.com/320x180',
                'duration' => 1500,
                'is_published' => true
            ],
        ];

        foreach ($videos as $video) {
            Video::create($video);
        }
    }
}
