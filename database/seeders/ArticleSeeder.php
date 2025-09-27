<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Getting Started with Laravel 10',
                'slug' => 'getting-started-with-laravel-10',
                'content' => '<p>Laravel 10 is the latest version of the popular PHP framework. In this comprehensive guide, we\'ll explore the new features and improvements that make Laravel 10 the best choice for modern web development.</p><h2>What\'s New in Laravel 10</h2><p>Laravel 10 introduces several exciting features including improved performance, better developer experience, and enhanced security features.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Mastering Database Migrations',
                'slug' => 'mastering-database-migrations',
                'content' => '<p>Database migrations are a crucial part of modern web development. Learn how to create, manage, and version control your database schema with Laravel\'s powerful migration system.</p><h2>Best Practices</h2><p>We\'ll cover the best practices for writing clean, maintainable migrations that work seamlessly across different environments.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Building RESTful APIs with Laravel',
                'slug' => 'building-restful-apis-with-laravel',
                'content' => '<p>Learn how to build robust RESTful APIs using Laravel. This comprehensive guide covers everything from basic routing to advanced authentication and authorization techniques.</p><h2>API Development</h2><p>Discover the tools and techniques that make Laravel the perfect choice for API development.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Advanced Eloquent Techniques',
                'slug' => 'advanced-eloquent-techniques',
                'content' => '<p>Eloquent is Laravel\'s powerful ORM. Master advanced techniques like relationships, accessors, mutators, and query optimization to build efficient database applications.</p><h2>Performance Optimization</h2><p>Learn how to optimize your Eloquent queries for maximum performance.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Authentication Best Practices',
                'slug' => 'authentication-best-practices',
                'content' => '<p>Security is paramount in web applications. Learn the best practices for implementing secure authentication systems in Laravel.</p><h2>Security Measures</h2><p>Explore Laravel\'s built-in security features and learn how to implement custom authentication flows.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Testing Laravel Applications',
                'slug' => 'testing-laravel-applications',
                'content' => '<p>Testing is essential for maintaining code quality. Learn how to write effective tests for your Laravel applications using PHPUnit and Laravel\'s testing tools.</p><h2>Test-Driven Development</h2><p>Discover how to implement TDD in your Laravel projects for better code reliability.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Deploying Laravel Applications',
                'slug' => 'deploying-laravel-applications',
                'content' => '<p>Learn the best practices for deploying Laravel applications to production environments. From shared hosting to cloud platforms, we\'ve got you covered.</p><h2>Deployment Strategies</h2><p>Explore different deployment strategies and choose the right one for your project.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Performance Optimization Tips',
                'slug' => 'performance-optimization-tips',
                'content' => '<p>Performance matters. Learn practical tips and techniques to optimize your Laravel applications for speed and efficiency.</p><h2>Caching Strategies</h2><p>Master Laravel\'s caching system and learn when and how to cache effectively.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Working with Queues and Jobs',
                'slug' => 'working-with-queues-and-jobs',
                'content' => '<p>Queues are essential for handling time-consuming tasks. Learn how to implement and manage queues in Laravel applications.</p><h2>Background Processing</h2><p>Discover how to use queues to improve user experience and application performance.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Security Best Practices',
                'slug' => 'security-best-practices',
                'content' => '<p>Security is not optional. Learn comprehensive security practices to protect your Laravel applications from common vulnerabilities.</p><h2>Common Threats</h2><p>Identify and mitigate common security threats in web applications.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Building Real-Time Applications',
                'slug' => 'building-real-time-applications',
                'content' => '<p>Real-time features are increasingly important in modern web applications. Learn how to build real-time features using Laravel and WebSockets.</p><h2>WebSocket Integration</h2><p>Discover how to integrate WebSockets with Laravel for real-time communication.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
            [
                'title' => 'Advanced Routing Techniques',
                'slug' => 'advanced-routing-techniques',
                'content' => '<p>Master Laravel\'s routing system with advanced techniques for building complex applications. Learn about route groups, middleware, and custom route definitions.</p><h2>Route Optimization</h2><p>Optimize your routes for better performance and maintainability.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'is_published' => true
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }
    }
}
