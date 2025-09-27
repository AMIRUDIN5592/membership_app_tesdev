@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
<div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full mb-6">
                <i class="fas fa-user text-white text-2xl"></i>
            </div>
            <h1 class="text-4xl font-bold gradient-text mb-4">Profile Settings</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Manage your account information and preferences
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <!-- Profile Information Card -->
        <div class="content-card mb-8">
            <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Profile Information</h2>
                        <p class="text-gray-600">Update your account's profile information and email address.</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-xl"></i>
                    </div>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <span class="text-green-800 font-medium">{{ session('status') }}</span>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user mr-2"></i>Full Name
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ auth()->user()->name }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               required
                               autofocus>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Email Address
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ auth()->user()->email }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                               required>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror

                        @if (auth()->user()->email_verified_at === null)
                            <p class="mt-3 text-sm text-gray-600">
                                Your email address is unverified.
                                <a href="{{ route('verification.send') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                    Click here to re-send the verification email.
                                </a>
                            </p>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary-custom px-8 py-3 rounded-lg font-medium text-white inline-flex items-center">
                            <i class="fas fa-save mr-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Update Card -->
        <div class="content-card mb-8">
            <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Update Password</h2>
                        <p class="text-gray-600">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-lock text-white text-xl"></i>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key mr-2"></i>Current Password
                        </label>
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                               required autocomplete="current-password">
                        @error('current_password')
                            <p class="mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>New Password
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                               required autocomplete="new-password">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock mr-2"></i>Confirm Password
                        </label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors"
                               required autocomplete="new-password">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-to-r from-green-500 to-emerald-600 px-8 py-3 rounded-lg font-medium text-white inline-flex items-center hover:from-green-600 hover:to-emerald-700 transition-all">
                            <i class="fas fa-shield-alt mr-2"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Membership Information Card -->
        @if(auth()->user()->membershipType)
        <div class="content-card mb-8">
            <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">Membership Information</h2>
                        <p class="text-gray-600">View and manage your current membership plan.</p>
                    </div>
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-crown text-white text-xl"></i>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="stat-card p-6 rounded-xl">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-600">Current Plan</span>
                            <span class="membership-badge">{{ auth()->user()->membershipType->name }}</span>
                        </div>
                        <div class="text-2xl font-bold gradient-text">${{ number_format(auth()->user()->membershipType->price, 2) }}/year</div>
                    </div>

                    <div class="stat-card p-6 rounded-xl">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-gray-600">Access Level</span>
                            <i class="fas fa-star text-yellow-500"></i>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>Articles:</span>
                                <span class="font-medium">{{ auth()->user()->membershipType->max_articles == -1 ? 'Unlimited' : auth()->user()->membershipType->max_articles }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Videos:</span>
                                <span class="font-medium">{{ auth()->user()->membershipType->max_videos == -1 ? 'Unlimited' : auth()->user()->membershipType->max_videos }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <a href="{{ route('membership.upgrade') }}" class="btn-primary-custom px-8 py-3 rounded-lg font-medium text-white inline-flex items-center">
                        <i class="fas fa-arrow-up mr-2"></i>Upgrade Membership
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Delete Account Card -->
        <div class="content-card border-l-4 border-red-500">
            <div class="p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-red-600 mb-2">Delete Account</h2>
                        <p class="text-gray-600">Permanently delete your account and all associated data.</p>
                    </div>
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                </div>

                <p class="text-red-600 mb-6 font-medium">
                    <i class="fas fa-warning mr-2"></i>
                    This action cannot be undone. Please be certain.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-6">
                    @csrf
                    @method('DELETE')

                    <!-- Password Confirmation -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key mr-2"></i>Please confirm your password to continue
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="w-full px-4 py-3 border border-red-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-colors"
                               required autocomplete="current-password">
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit"
                                onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')"
                                class="bg-red-600 hover:bg-red-700 px-8 py-3 rounded-lg font-medium text-white inline-flex items-center transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
