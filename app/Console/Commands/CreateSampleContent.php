<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Article;
use App\Models\Video;

class CreateSampleContent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'content:create-sample';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create sample articles and videos for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating sample content...');

        // Create sample articles
        $articles = [
            [
                'title' => 'Getting Started with Laravel',
                'content' => '<h2>Introduction to Laravel</h2><p>Laravel is a powerful PHP framework that makes web development enjoyable and creative. In this comprehensive guide, we\'ll explore the fundamentals of Laravel and how you can leverage its features to build amazing web applications.</p><h3>What Makes Laravel Special?</h3><p>Laravel provides an elegant syntax and a rich set of tools that help developers focus on creating applications without worrying about the complexities of common tasks.</p><h3>Key Features</h3><ul><li>Eloquent ORM for database interactions</li><li>Blade templating engine</li><li>Robust routing system</li><li>Powerful authentication</li><li>Artisan command-line tool</li></ul><p>Whether you\'re building a simple blog or a complex enterprise application, Laravel has got you covered with its expressive syntax and developer-friendly approach.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400/3B82F6/FFFFFF?text=Laravel+Tutorial',
                'slug' => 'getting-started-with-laravel',
                'is_published' => true,
            ],
            [
                'title' => 'Advanced Database Techniques',
                'content' => '<h2>Mastering Database Operations</h2><p>Database management is a crucial aspect of any web application. This article dives deep into advanced database techniques that will help you build more efficient and scalable applications.</p><h3>Database Optimization</h3><p>Learn how to optimize your database queries, use proper indexing, and implement caching strategies to improve application performance.</p><h3>Relationships and Eager Loading</h3><p>Understanding database relationships and implementing eager loading can significantly reduce the number of database queries your application makes.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400/10B981/FFFFFF?text=Database+Optimization',
                'slug' => 'advanced-database-techniques',
                'is_published' => true,
            ],
            [
                'title' => 'Building RESTful APIs',
                'content' => '<h2>API Development Best Practices</h2><p>Building robust RESTful APIs is essential for modern web applications. This comprehensive guide covers everything you need to know about API development with Laravel.</p><h3>API Design Principles</h3><p>Learn the fundamental principles of RESTful API design, including proper resource naming, HTTP methods usage, and response formatting.</p><h3>Authentication and Security</h3><p>Implement secure authentication mechanisms and protect your APIs from common security vulnerabilities.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400/8B5CF6/FFFFFF?text=API+Development',
                'slug' => 'building-restful-apis',
                'is_published' => true,
            ],
            [
                'title' => 'Frontend Integration with Vue.js',
                'content' => '<h2>Modern Frontend Development</h2><p>Integrating Vue.js with Laravel provides a powerful combination for building modern, interactive web applications.</p><h3>Vue.js Fundamentals</h3><p>Learn the core concepts of Vue.js, including components, reactive data binding, and component lifecycle.</p><h3>Laravel + Vue Integration</h3><p>Discover how to seamlessly integrate Vue.js components into your Laravel application using Laravel Mix and Blade templates.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400/059669/FFFFFF?text=Vue.js+Integration',
                'slug' => 'frontend-integration-with-vuejs',
                'is_published' => true,
            ],
            [
                'title' => 'Testing Strategies for Laravel',
                'content' => '<h2>Comprehensive Testing Guide</h2><p>Testing is crucial for maintaining code quality and application reliability. Learn how to implement effective testing strategies in your Laravel applications.</p><h3>Unit Testing</h3><p>Master the art of writing unit tests for your application logic and business rules.</p><h3>Feature Testing</h3><p>Build comprehensive feature tests to ensure your application works as expected from the user\'s perspective.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400/DC2626/FFFFFF?text=Testing+Strategies',
                'slug' => 'testing-strategies-for-laravel',
                'is_published' => true,
            ],
        ];

        foreach ($articles as $articleData) {
            $article = Article::create($articleData);
            $this->line("Created article: {$article->title}");
        }

        // Create sample videos
        $videos = [
            [
                'title' => 'Laravel Basics: Your First Application',
                'description' => 'Learn how to create your first Laravel application from scratch. This comprehensive tutorial covers installation, setup, and building a simple CRUD application.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'thumbnail_url' => 'https://via.placeholder.com/640x360/3B82F6/FFFFFF?text=Laravel+Basics',
                'duration' => 1800, // 30 minutes
                'slug' => 'laravel-basics-first-application',
                'is_published' => true,
            ],
            [
                'title' => 'Database Migrations and Models',
                'description' => 'Master Laravel migrations and Eloquent models. Learn how to design database schemas and create powerful model relationships.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'thumbnail_url' => 'https://via.placeholder.com/640x360/10B981/FFFFFF?text=Database+Migrations',
                'duration' => 2400, // 40 minutes
                'slug' => 'database-migrations-and-models',
                'is_published' => true,
            ],
            [
                'title' => 'Authentication System Deep Dive',
                'description' => 'Build a complete authentication system with Laravel. Learn about user registration, login, password reset, and role-based access control.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'thumbnail_url' => 'https://via.placeholder.com/640x360/8B5CF6/FFFFFF?text=Authentication+System',
                'duration' => 3000, // 50 minutes
                'slug' => 'authentication-system-deep-dive',
                'is_published' => true,
            ],
            [
                'title' => 'API Development with Laravel',
                'description' => 'Build professional RESTful APIs with Laravel. Learn about authentication, rate limiting, and API documentation.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'thumbnail_url' => 'https://via.placeholder.com/640x360/059669/FFFFFF?text=API+Development',
                'duration' => 2700, // 45 minutes
                'slug' => 'api-development-with-laravel',
                'is_published' => true,
            ],
            [
                'title' => 'Testing Laravel Applications',
                'description' => 'Learn how to write comprehensive tests for your Laravel applications. Covers unit tests, feature tests, and integration testing.',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'thumbnail_url' => 'https://via.placeholder.com/640x360/DC2626/FFFFFF?text=Testing+Laravel',
                'duration' => 2100, // 35 minutes
                'slug' => 'testing-laravel-applications',
                'is_published' => true,
            ],
        ];

        foreach ($videos as $videoData) {
            $video = Video::create($videoData);
            $this->line("Created video: {$video->title}");
        }

        $this->info('Sample content created successfully!');
        $this->line('Articles created: ' . count($articles));
        $this->line('Videos created: ' . count($videos));
    }
}
