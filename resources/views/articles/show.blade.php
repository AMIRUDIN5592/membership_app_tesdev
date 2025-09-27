@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb Navigation -->
    <div class="max-w-7xl mx-auto mb-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('articles.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                            Articles
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ Str::limit($article->title, 50) }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Article Content -->
    <div class="max-w-4xl mx-auto">
        <article class="content-card overflow-hidden">
            <!-- Featured Image -->
            @if($article->featured_image)
                <div class="relative h-64 md:h-96 overflow-hidden">
                    <img src="{{ $article->featured_image }}"
                         alt="{{ $article->title }}"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <div class="content-card px-4 py-2 inline-block">
                            <span class="membership-badge text-xs">
                                <i class="fas fa-star mr-1"></i>{{ auth()->user()->membershipType->name }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Article Body -->
            <div class="p-8">
                <!-- Article Header -->
                <header class="mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                        {{ $article->title }}
                    </h1>

                    <!-- Article Meta -->
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Admin</p>
                                <p class="text-xs text-gray-500">{{ $article->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>

                        @if($article->reading_time)
                            <div class="flex items-center">
                                <i class="fas fa-clock text-blue-500 mr-2"></i>
                                <span>{{ $article->reading_time }} min read</span>
                            </div>
                        @endif

                        <div class="flex items-center">
                            <i class="fas fa-eye text-green-500 mr-2"></i>
                            <span>{{ number_format($article->views ?? 0) }} views</span>
                        </div>
                    </div>
                </header>

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none">
                    <div class="text-gray-800 leading-relaxed">
                        {!! $article->content !!}
                    </div>
                </div>

                <!-- Article Tags -->
                @if($article->tags)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(explode(',', $article->tags) as $tag)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-tag mr-1"></i>{{ trim($tag) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Share and Actions -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <span class="text-sm font-medium text-gray-700">Share this article:</span>
                            <div class="flex space-x-2">
                                <button class="w-8 h-8 bg-blue-500 hover:bg-blue-600 text-white rounded-full flex items-center justify-center transition-colors">
                                    <i class="fab fa-facebook-f text-xs"></i>
                                </button>
                                <button class="w-8 h-8 bg-blue-400 hover:bg-blue-500 text-white rounded-full flex items-center justify-center transition-colors">
                                    <i class="fab fa-twitter text-xs"></i>
                                </button>
                                <button class="w-8 h-8 bg-blue-600 hover:bg-blue-700 text-white rounded-full flex items-center justify-center transition-colors">
                                    <i class="fab fa-linkedin-in text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <a href="{{ route('articles.index') }}" class="btn-primary-custom px-6 py-2 rounded-lg font-medium text-white inline-flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Articles
                        </a>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Placeholder for related articles -->
                <div class="content-card p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-indigo-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">More Articles</h3>
                            <p class="text-sm text-gray-600">Discover more content from our collection</p>
                        </div>
                    </div>
                </div>
                <div class="content-card p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-video text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Video Content</h3>
                            <p class="text-sm text-gray-600">Watch our exclusive video collection</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection