@extends('layouts.app')

@section('title', 'Choose Membership')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full mb-6">
            <i class="fas fa-crown text-white text-2xl"></i>
        </div>
        <h1 class="text-4xl font-bold gradient-text mb-4">Choose Your Membership Plan</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Unlock exclusive content and features by selecting a membership plan that fits your needs. Upgrade anytime to access more premium content.
        </p>
    </div>

    <!-- Error Message -->
    @if (session('error'))
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                <span class="text-red-800 font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Membership Plans -->
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($membershipTypes as $type)
                <div class="group">
                    <div class="content-card h-full border-2 border-gray-200 hover:border-purple-400 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl relative overflow-hidden">
                        <!-- Popular Badge for Type B -->
                        @if($type->price == 50)
                            <div class="absolute top-4 right-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                <i class="fas fa-star mr-1"></i>POPULAR
                            </div>
                        @endif

                        <!-- Best Value Badge for Type C -->
                        @if($type->price == 100)
                            <div class="absolute top-4 right-4 bg-gradient-to-r from-purple-500 to-purple-600 text-white px-3 py-1 rounded-full text-xs font-bold z-10">
                                <i class="fas fa-crown mr-1"></i>BEST VALUE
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
                                        @if($type->price == 0)
                                            bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700
                                        @elseif($type->price == 50)
                                            bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700
                                        @else
                                            bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700
                                        @endif
                                    "
                                    onmouseover="this.style.transform='scale(1.05)'"
                                    onmouseout="this.style.transform='scale(1)'">
                                    @if($type->price == 0)
                                        <i class="fas fa-rocket mr-2"></i>Start Free Plan
                                    @elseif($type->price == 50)
                                        <i class="fas fa-star mr-2"></i>Choose {{ $type->name }}
                                    @else
                                        <i class="fas fa-crown mr-2"></i>Go Premium
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Comparison Table -->
    <div class="max-w-6xl mx-auto mt-16">
        <div class="content-card p-8">
            <h2 class="text-2xl font-bold text-center mb-8 gradient-text">Plan Comparison</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-4 px-4 font-semibold text-gray-800">Features</th>
                            @foreach($membershipTypes as $type)
                                <th class="text-center py-4 px-4 font-semibold text-gray-800">{{ $type->name }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-gray-100">
                            <td class="py-4 px-4 font-medium text-gray-700">Articles Access</td>
                            @foreach($membershipTypes as $type)
                                <td class="text-center py-4 px-4">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold">
                                        {{ $type->max_articles == -1 ? '∞' : $type->max_articles }}
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-4 px-4 font-medium text-gray-700">Videos Access</td>
                            @foreach($membershipTypes as $type)
                                <td class="text-center py-4 px-4">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 text-purple-600 font-bold">
                                        {{ $type->max_videos == -1 ? '∞' : $type->max_videos }}
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                        <tr class="border-b border-gray-100">
                            <td class="py-4 px-4 font-medium text-gray-700">Price</td>
                            @foreach($membershipTypes as $type)
                                <td class="text-center py-4 px-4">
                                    @if($type->price == 0)
                                        <span class="text-green-600 font-bold">Free</span>
                                    @else
                                        <span class="gradient-text font-bold">${{ number_format($type->price, 2) }}</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-4xl mx-auto mt-16">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold gradient-text mb-4">Frequently Asked Questions</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-blue-500 mr-2"></i>
                    Can I cancel anytime?
                </h3>
                <p class="text-gray-600">Yes, you can cancel your membership at any time without any penalties or hidden fees.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-purple-500 mr-2"></i>
                    Do you offer refunds?
                </h3>
                <p class="text-gray-600">We offer a 30-day money-back guarantee for all paid memberships.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-green-500 mr-2"></i>
                    Can I upgrade later?
                </h3>
                <p class="text-gray-600">Absolutely! You can upgrade your plan at any time and only pay the difference.</p>
            </div>
            <div class="content-card p-6">
                <h3 class="font-semibold text-lg mb-3 flex items-center">
                    <i class="fas fa-question-circle text-orange-500 mr-2"></i>
                    Is payment secure?
                </h3>
                <p class="text-gray-600">Yes, we use industry-standard encryption and secure payment processors.</p>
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