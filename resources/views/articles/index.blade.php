@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full mb-6">
                <i class="fas fa-newspaper text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold gradient-text mb-4">Articles</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Explore our collection of premium articles curated exclusively for our members.
            </p>
        </div>

        <!-- Membership Status -->
        <div class="flex justify-center mb-8">
            <div class="content-card px-6 py-3 inline-flex items-center space-x-3">
                <i class="fas fa-star text-purple-500"></i>
                <span class="font-medium text-gray-700">Current Membership:</span>
                <span class="membership-badge">{{ auth()->user()->membershipType->name }}</span>
            </div>
        </div>

        <!-- Access Limit Notice -->
        @if (auth()->user()->membershipType->max_articles !== -1)
            <div class="max-w-4xl mx-auto mb-8">
                <div class="content-card p-6 border-l-4 border-blue-500 bg-blue-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Access Limit</h3>
                                <p class="text-gray-600">You can view up to <span class="font-bold text-blue-600">{{ auth()->user()->membershipType->max_articles }}</span> articles with your current plan.</p>
                            </div>
                        </div>
                        <a href="{{ route('membership.upgrade') }}" class="btn-primary-custom px-6 py-3 rounded-lg font-medium text-white inline-flex items-center">
                            <i class="fas fa-arrow-up mr-2"></i>Upgrade Plan
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Articles Grid -->
    <div class="max-w-7xl mx-auto">
        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($articles as $article)
                    <div class="group">
                        <div class="content-card h-full overflow-hidden transition-all duration-300 hover:shadow-2xl hover:scale-105">
                            <!-- Featured Image -->
                            @if($article->featured_image)
                                <div class="relative h-48 overflow-hidden">
                                    <img src="{{ $article->featured_image }}"
                                         alt="{{ $article->title }}"
                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                </div>
                            @else
                                <div class="relative h-48 bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center">
                                    <i class="fas fa-newspaper text-white text-4xl opacity-50"></i>
                                </div>
                            @endif

                            <!-- Article Content -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-blue-600 transition-colors">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ Str::limit(strip_tags($article->content), 150) }}
                                </p>

                                <!-- Meta Info -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <i class="fas fa-calendar-alt mr-2"></i>
                                        <span>{{ $article->created_at->format('M d, Y') }}</span>
                                    </div>
                                    @if($article->reading_time)
                                        <div class="flex items-center text-sm text-gray-500">
                                            <i class="fas fa-clock mr-2"></i>
                                            <span>{{ $article->reading_time }} min read</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Read More Button -->
                                <a href="{{ route('articles.show', $article) }}"
                                   class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-3 px-4 rounded-lg font-medium transition-all duration-300 hover:from-blue-600 hover:to-indigo-700 hover:shadow-lg inline-flex items-center justify-center">
                                    <i class="fas fa-book-open mr-2"></i>Read Article
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- No Articles State -->
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                    <i class="fas fa-newspaper text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">No Articles Available</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    There are no articles available for your current membership level.
                </p>
                <a href="{{ route('membership.upgrade') }}" class="btn-primary-custom px-8 py-3 rounded-lg font-medium text-white inline-flex items-center">
                    <i class="fas fa-crown mr-2"></i>Upgrade Your Membership
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Add entrance animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .group {
        animation: fadeInUp 0.6s ease forwards;
        opacity: 0;
    }

    .group:nth-child(1) { animation-delay: 0.1s; }
    .group:nth-child(2) { animation-delay: 0.2s; }
    .group:nth-child(3) { animation-delay: 0.3s; }
    .group:nth-child(4) { animation-delay: 0.4s; }
    .group:nth-child(5) { animation-delay: 0.5s; }
    .group:nth-child(6) { animation-delay: 0.6s; }
</style>
@endsection