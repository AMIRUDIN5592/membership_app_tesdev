@extends('layouts.app')

@section('title', 'Upgrade Membership')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full mb-6">
            <i class="fas fa-arrow-up text-white text-2xl"></i>
        </div>
        <h1 class="text-4xl font-bold gradient-text mb-4">Upgrade Your Membership</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Choose a better plan to unlock more features and content. Upgrade anytime to access premium articles and videos.
        </p>
    </div>

    <!-- Current Membership Status -->
    @if($currentMembership)
        <div class="max-w-4xl mx-auto mb-8">
            <div class="content-card p-6 border-l-4 border-blue-500 bg-blue-50">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-crown text-white"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-800">Current Membership</h3>
                        <p class="text-gray-600">
                            <span class="font-medium">{{ $currentMembership->name }}</span> •
                            Articles: {{ $currentMembership->max_articles == -1 ? 'Unlimited' : $currentMembership->max_articles }} •
                            Videos: {{ $currentMembership->max_videos == -1 ? 'Unlimited' : $currentMembership->max_videos }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                <span class="text-red-800 font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Success Message -->
    @if (session('success'))
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Upgrade Options -->
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($membershipTypes as $type)
                <div class="group">
                    <div class="content-card h-full border-2 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl relative overflow-hidden
                        @if($currentMembership && $currentMembership->id == $type->id)
                            border-green-500 bg-green-50
                        @else
                            border-gray-200 hover:border-purple-400
                        @endif
                    ">
                        <!-- Current Plan Badge -->
                        @if($currentMembership && $currentMembership->id == $type->id)
                            <div class="absolute top-4 right-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                <i class="fas fa-check mr-1"></i>CURRENT PLAN
                            </div>
                        @endif

                        <!-- Upgrade Badge -->
                        @if($currentMembership && $currentMembership->id != $type->id && $type->price > $currentMembership->price)
                            <div class="absolute top-4 right-4 bg-gradient-to-r from-purple-500 to-indigo-600 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                <i class="fas fa-arrow-up mr-1"></i>UPGRADE
                            </div>
                        @endif

                        <!-- Downgrade Badge -->
                        @if($currentMembership && $currentMembership->id != $type->id && $type->price < $currentMembership->price)
                            <div class="absolute top-4 right-4 bg-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                <i class="fas fa-arrow-down mr-1"></i>DOWNGRADE
                            </div>
                        @endif

                        <!-- Plan Header -->
                        <div class="text-center p-8 pb-6">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-4
                                @if($type->price == 0)
                                    bg-gradient-to-r from-green-400 to-green-600
                                @elseif($type->price == 50)
                                    bg-gradient-to-r from-blue-400 to-blue-600
                                @else
                                    bg-gradient-to-r from-purple-400 to-purple-600
                                @endif
                            ">
                                @if($type->price == 0)
                                    <i class="fas fa-gift text-white text-2xl"></i>
                                @elseif($type->price == 50)
                                    <i class="fas fa-star text-white text-2xl"></i>
                                @else
                                    <i class="fas fa-crown text-white text-2xl"></i>
                                @endif
                            </div>

                            <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $type->name }}</h3>
                            <div class="mb-4">
                                @if($type->price == 0)
                                    <span class="text-4xl font-bold text-green-600">Free</span>
                                @else
                                    <span class="text-4xl font-bold gradient-text">${{ number_format($type->price, 2) }}</span>
                                    <span class="text-gray-500">/year</span>
                                @endif
                            </div>
                            <p class="text-gray-600">{{ $type->description }}</p>
                        </div>

                        <!-- Plan Features -->
                        <div class="px-8 pb-6">
                            <div class="space-y-4">
                                <!-- Articles Access -->
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-newspaper text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Articles</p>
                                            <p class="text-sm text-gray-500">Access to articles</p>
                                        </div>
                                    </div>
                                    <span class="text-lg font-bold text-blue-600">
                                        {{ $type->max_articles == -1 ? '∞' : $type->max_articles }}
                                    </span>
                                </div>

                                <!-- Videos Access -->
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-video text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-800">Videos</p>
                                            <p class="text-sm text-gray-500">Access to videos</p>
                                        </div>
                                    </div>
                                    <span class="text-lg font-bold text-purple-600">
                                        {{ $type->max_videos == -1 ? '∞' : $type->max_videos }}
                                    </span>
                                </div>

                                <!-- Price Difference -->
                                @if($currentMembership && $currentMembership->id != $type->id)
                                    <div class="flex items-center justify-between p-3 rounded-lg
                                        @if($type->price > $currentMembership->price)
                                            bg-green-50 border border-green-200
                                        @else
                                            bg-orange-50 border border-orange-200
                                        @endif
                                    ">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3
                                                @if($type->price > $currentMembership->price)
                                                    bg-green-100
                                                @else
                                                    bg-orange-100
                                                @endif
                                            ">
                                                <i class="fas
                                                    @if($type->price > $currentMembership->price)
                                                        fa-plus text-green-600
                                                    @else
                                                    fa-minus text-orange-600
                                                    @endif
                                                "></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-800">Price Difference</p>
                                                <p class="text-sm text-gray-500">
                                                    @if($type->price > $currentMembership->price)
                                                        Additional cost
                                                    @else
                                                        Savings
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <span class="text-lg font-bold
                                            @if($type->price > $currentMembership->price)
                                                text-green-600
                                            @else
                                                text-orange-600
                                            @endif
                                        ">
                                            ${{ number_format(abs($type->price - $currentMembership->price), 2) }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Additional Features -->
                                <div class="mt-6 space-y-2">
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-check text-green-500 mr-2"></i>
                                        <span>Full HD Quality</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-check text-green-500 mr-2"></i>
                                        <span>24/7 Support</span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-check text-green-500 mr-2"></i>
                                        <span>Cancel Anytime</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="px-8 pb-8">
                            <form action="{{ route('membership.choose') }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="membership_type_id" value="{{ $type->id }}">
                                <button type="submit"
                                    class="w-full py-4 px-6 rounded-xl font-bold text-white transition-all duration-300 transform hover:scale-105 hover:shadow-lg
                                        @if($currentMembership && $currentMembership->id == $type->id)
                                            bg-gray-400 cursor-not-allowed
                                        @elseif($type->price == 0)
                                            bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700
                                        @elseif($type->price == 50)
                                            bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700
                                        @else
                                            bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700
                                        @endif
                                    "
                                    @if($currentMembership && $currentMembership->id == $type->id) disabled
                                    @else
                                        onmouseover="this.style.transform='scale(1.05)'"
                                        onmouseout="this.style.transform='scale(1)'"
                                    @endif>
                                    @if($currentMembership && $currentMembership->id == $type->id)
                                        <i class="fas fa-check mr-2"></i>Current Plan
                                    @elseif($type->price == 0)
                                        <i class="fas fa-rocket mr-2"></i>Switch to Free
                                    @elseif($type->price > ($currentMembership->price ?? 0))
                                        <i class="fas fa-arrow-up mr-2"></i>Upgrade Now
                                    @else
                                        <i class="fas fa-arrow-down mr-2"></i>Downgrade Plan
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Comparison Section -->
    <div class="max-w-4xl mx-auto mt-16">
        <div class="content-card p-8">
            <h2 class="text-2xl font-bold text-center mb-8 gradient-text">Upgrade Benefits</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-unlock text-purple-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Unlock Premium Content</h3>
                        <p class="text-gray-600">Get access to exclusive articles and videos that are not available in lower tiers.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-infinity text-blue-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Unlimited Access</h3>
                        <p class="text-gray-600">Enjoy unlimited access to all content with our premium membership plans.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-headset text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Priority Support</h3>
                        <p class="text-gray-600">Get priority customer support with faster response times for premium members.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0 w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-download text-orange-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Download Content</h3>
                        <p class="text-gray-600">Download articles and videos for offline viewing with premium plans.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-4xl mx-auto mt-16">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-4">Upgrade Questions</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-blue-500 mr-2"></i>
                    Can I upgrade anytime?
                </h3>
                <p class="text-gray-600">Yes, you can upgrade your membership at any time. You'll only pay the prorated difference.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-purple-500 mr-2"></i>
                    What happens to my current subscription?
                </h3>
                <p class="text-gray-600">Your current subscription will be upgraded immediately, and any remaining time will be credited.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-green-500 mr-2"></i>
                    Can I downgrade later?
                </h3>
                <p class="text-gray-600">Yes, you can downgrade your plan at any time. Changes will take effect at your next billing cycle.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-orange-500 mr-2"></i>
                    Is there a refund policy?
                </h3>
                <p class="text-gray-600">We offer prorated refunds for downgrades within 30 days of upgrade.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .group:hover .content-card {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
    }

    .content-card {
        transition: all 0.3s ease;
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
</style>
@endsection