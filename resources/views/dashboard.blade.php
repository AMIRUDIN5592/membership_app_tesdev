@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Welcome back, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 text-lg">Manage your membership and access exclusive content</p>
    </div>

    @if(auth()->user()->membershipType)
        <!-- Membership Status Card -->
        <div class="content-card p-6" style="z-index: 1 !important; position: relative !important;">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-crown text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ auth()->user()->membershipType->name }} Membership</h3>
                        <p class="text-gray-600">Active since {{ auth()->user()->membershipType->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                <span class="membership-badge">
                    <i class="fas fa-star mr-1"></i>Active
                </span>
            </div>

            <!-- Access Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="stat-card p-4 rounded-xl" style="z-index: 1 !important; position: relative !important;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Articles Access</p>
                            <p class="text-2xl font-bold gradient-text">
                                {{ auth()->user()->membershipType->max_articles == -1 ? '∞' : auth()->user()->membershipType->max_articles }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-newspaper text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stat-card p-4 rounded-xl" style="z-index: 1 !important; position: relative !important;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm">Videos Access</p>
                            <p class="text-2xl font-bold gradient-text">
                                {{ auth()->user()->membershipType->max_videos == -1 ? '∞' : auth()->user()->membershipType->max_videos }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-video text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('membership.upgrade') }}" class="btn-primary-custom text-white px-6 py-3 rounded-xl font-medium text-center">
                    <i class="fas fa-arrow-up mr-2"></i>Upgrade Membership
                </a>
                <a href="{{ route('articles.index') }}" class="content-card flex-1 flex items-center justify-center px-6 py-3 rounded-xl hover:bg-blue-50 transition-colors">
                    <i class="fas fa-newspaper text-blue-600 mr-3"></i>
                    <span class="font-medium text-gray-700">Browse Articles</span>
                </a>
                <a href="{{ route('videos.index') }}" class="content-card flex-1 flex items-center justify-center px-6 py-3 rounded-xl hover:bg-purple-50 transition-colors">
                    <i class="fas fa-video text-purple-600 mr-3"></i>
                    <span class="font-medium text-gray-700">Watch Videos</span>
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="stat-card p-6 rounded-xl" style="z-index: 1 !important; position: relative !important;">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-green-600 text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Your Progress</h4>
                <p class="text-gray-600 text-sm mb-4">Track your learning journey</p>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full" style="width: 65%"></div>
                </div>
                <p class="text-xs text-gray-500 mt-2">65% Complete</p>
            </div>

            <div class="stat-card p-6 rounded-xl" style="z-index: 1 !important; position: relative !important;">
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-clock text-orange-600 text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Recent Activity</h4>
                <p class="text-gray-600 text-sm mb-4">Your latest interactions</p>
                <ul class="text-xs text-gray-500 space-y-1">
                    <li>• Read "Advanced Laravel Tips"</li>
                    <li>• Watched "Database Design"</li>
                    <li>• Completed PHP Quiz</li>
                </ul>
            </div>

            <div class="stat-card p-6 rounded-xl" style="z-index: 1 !important; position: relative !important;">
                <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-trophy text-pink-600 text-xl"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Achievements</h4>
                <p class="text-gray-600 text-sm mb-4">Your accomplishments</p>
                <div class="flex space-x-2">
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">🏆 Starter</span>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">📚 Reader</span>
                    <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">🎬 Viewer</span>
                </div>
            </div>
        </div>

    @else
        <!-- No Membership Card -->
        <div class="content-card p-8 text-center" style="z-index: 1 !important; position: relative !important;">
            <div class="w-20 h-20 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-crown text-white text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Choose Your Membership Plan</h2>
            <p class="text-gray-600 mb-6 max-w-md mx-auto">
                Unlock exclusive content and features by selecting a membership plan that fits your needs.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="content-card p-4 border-2 border-gray-200">
                    <h4 class="font-bold text-green-600 mb-2">Type A - Free</h4>
                    <p class="text-sm text-gray-600">3 Articles • 3 Videos</p>
                </div>
                <div class="content-card p-4 border-2 border-blue-400">
                    <h4 class="font-bold text-blue-600 mb-2">Type B - $50/yr</h4>
                    <p class="text-sm text-gray-600">10 Articles • 10 Videos</p>
                </div>
                <div class="content-card p-4 border-2 border-purple-400">
                    <h4 class="font-bold text-purple-600 mb-2">Type C - $100/yr</h4>
                    <p class="text-sm text-gray-600">Unlimited Access</p>
                </div>
            </div>

            <a href="{{ route('membership.select') }}" class="btn-primary-custom text-white px-8 py-3 rounded-xl font-medium inline-block">
                <i class="fas fa-arrow-right mr-2"></i>Select Membership Plan
            </a>
        </div>
    @endif
</div>
@endsection