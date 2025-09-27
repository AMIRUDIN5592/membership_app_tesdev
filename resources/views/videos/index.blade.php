@extends('layouts.app')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full mb-6">
                <i class="fas fa-video text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold gradient-text mb-4">Videos</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Watch our exclusive collection of premium videos available only to our members.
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
        @if (auth()->user()->membershipType->max_videos !== -1)
            <div class="max-w-4xl mx-auto mb-8">
                <div class="content-card p-6 border-l-4 border-purple-500 bg-purple-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-info-circle text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 mb-1">Access Limit</h3>
                                <p class="text-gray-600">You can view up to <span class="font-bold text-purple-600">{{ auth()->user()->membershipType->max_videos }}</span> videos with your current plan.</p>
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

    <!-- Videos Grid -->
    <div class="max-w-7xl mx-auto">
        @if($videos->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($videos as $video)
                    <div class="group">
                        <div class="content-card h-full overflow-hidden transition-all duration-300 hover:shadow-2xl hover:scale-105">
                            <!-- Video Thumbnail -->
                            <div class="relative h-48 overflow-hidden bg-gray-900">
                                @if($video->thumbnail_url)
                                    <img src="{{ $video->thumbnail_url }}"
                                         alt="{{ $video->title }}"
                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-purple-600 to-pink-600 flex items-center justify-center">
                                        <i class="fas fa-play text-white text-4xl opacity-70"></i>
                                    </div>
                                @endif

                                <!-- Play Button Overlay -->
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center transition-all duration-300 group-hover:bg-white/30 group-hover:scale-110">
                                        <i class="fas fa-play text-white text-xl ml-1"></i>
                                    </div>
                                </div>

                                <!-- Duration Badge -->
                                @if($video->duration)
                                    <div class="absolute bottom-3 right-3 bg-black/80 backdrop-blur-sm px-2 py-1 rounded text-white text-sm font-medium">
                                        {{ gmdate('i:s', $video->duration) }}
                                    </div>
                                @endif

                                <!-- Video Quality Badge -->
                                <div class="absolute top-3 left-3 bg-gradient-to-r from-purple-500 to-pink-500 px-2 py-1 rounded text-white text-xs font-bold">
                                    <i class="fas fa-hd-video mr-1"></i>HD
                                </div>
                            </div>

                            <!-- Video Content -->
                            <div class="p-6">
                                <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-purple-600 transition-colors">
                                    {{ $video->title }}
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-3">
                                    {{ Str::limit(strip_tags($video->description), 100) }}
                                </p>

                                <!-- Video Meta Info -->
                                <div class="flex items-center justify-between mb-4">
                                    @if($video->duration)
                                        <div class="flex items-center text-sm text-gray-500">
                                            <i class="fas fa-clock mr-2"></i>
                                            <span>{{ gmdate('i:s', $video->duration) }}</span>
                                        </div>
                                    @endif
                                    @if($video->views)
                                        <div class="flex items-center text-sm text-gray-500">
                                            <i class="fas fa-eye mr-2"></i>
                                            <span>{{ number_format($video->views) }} views</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Watch Button -->
                                <a href="{{ route('videos.show', $video) }}"
                                   class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white py-3 px-4 rounded-lg font-medium transition-all duration-300 hover:from-purple-600 hover:to-pink-700 hover:shadow-lg inline-flex items-center justify-center">
                                    <i class="fas fa-play mr-2"></i>Watch Video
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- No Videos State -->
            <div class="text-center py-16">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6">
                    <i class="fas fa-video text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">No Videos Available</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    There are no videos available for your current membership level.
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