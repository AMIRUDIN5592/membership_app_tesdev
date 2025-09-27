@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <!-- Breadcrumb Navigation -->
    <div class="max-w-7xl mx-auto mb-6">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                        <i class="fas fa-home mr-2"></i>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <a href="{{ route('videos.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-purple-600 md:ml-2">
                            Videos
                        </a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ Str::limit($video->title, 50) }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Video Content -->
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Video Player -->
            <div class="lg:col-span-2">
                <article class="content-card overflow-hidden">
                    <!-- Video Player -->
                    <div class="relative bg-black aspect-video">
                        @if($video->video_url)
                            <iframe src="{{ $video->video_url }}"
                                    class="w-full h-full"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                            </iframe>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-purple-600 to-pink-600 flex items-center justify-center">
                                <div class="text-center">
                                    <i class="fas fa-play text-white text-6xl mb-4 opacity-70"></i>
                                    <p class="text-white text-xl">Video Not Available</p>
                                </div>
                            </div>
                        @endif

                        <!-- Video Overlay Info -->
                        <div class="absolute bottom-4 left-4 right-4">
                            <div class="content-card px-3 py-2 inline-block">
                                <span class="membership-badge text-xs">
                                    <i class="fas fa-star mr-1"></i>{{ auth()->user()->membershipType->name }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Video Info -->
                    <div class="p-6">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">
                            {{ $video->title }}
                        </h1>

                        <!-- Video Meta -->
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-6">
                            <div class="flex items-center">
                                <i class="fas fa-calendar text-purple-500 mr-2"></i>
                                <span>{{ $video->created_at->format('M d, Y') }}</span>
                            </div>

                            @if($video->duration)
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-blue-500 mr-2"></i>
                                    <span>{{ gmdate('i:s', $video->duration) }}</span>
                                </div>
                            @endif

                            @if($video->views)
                                <div class="flex items-center">
                                    <i class="fas fa-eye text-green-500 mr-2"></i>
                                    <span>{{ number_format($video->views) }} views</span>
                                </div>
                            @endif

                            <div class="flex items-center">
                                <i class="fas fa-hd-video text-red-500 mr-2"></i>
                                <span>HD Quality</span>
                            </div>
                        </div>

                        <!-- Video Actions -->
                        <div class="flex flex-wrap gap-3 mb-6">
                            <button class="flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                                <i class="fas fa-thumbs-up mr-2"></i>
                                <span>Like</span>
                            </button>
                            <button class="flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                                <i class="fas fa-share mr-2"></i>
                                <span>Share</span>
                            </button>
                            <button class="flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                <span>Save</span>
                            </button>
                        </div>

                        <!-- Description -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                            <div class="text-gray-700 leading-relaxed">
                                <p>{{ $video->description }}</p>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Channel Info -->
                <div class="content-card p-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-play text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900">Membership App</h3>
                            <p class="text-sm text-gray-600">Premium Content Provider</p>
                            <button class="mt-2 px-4 py-1 bg-purple-500 hover:bg-purple-600 text-white text-sm rounded-lg transition-colors">
                                Subscribe
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Video Stats -->
                <div class="content-card p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Video Statistics</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Quality</span>
                            <span class="font-medium text-green-600">HD 1080p</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Format</span>
                            <span class="font-medium">MP4</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Audio</span>
                            <span class="font-medium">Stereo</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Subtitles</span>
                            <span class="font-medium">Available</span>
                        </div>
                    </div>
                </div>

                <!-- Related Videos -->
                <div class="content-card p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Related Videos</h3>
                    <div class="space-y-4">
                        <!-- Placeholder related videos -->
                        <div class="flex space-x-3">
                            <div class="w-24 h-16 bg-gradient-to-br from-purple-400 to-pink-500 rounded-lg flex-shrink-0"></div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm line-clamp-2">More Premium Content</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ now()->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <div class="w-24 h-16 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-lg flex-shrink-0"></div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm line-clamp-2">Exclusive Member Videos</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ now()->subDay()->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <a href="{{ route('videos.index') }}" class="btn-primary-custom w-full px-6 py-3 rounded-lg font-medium text-white inline-flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Videos
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection