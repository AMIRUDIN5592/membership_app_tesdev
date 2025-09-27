<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Membership App') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif !important;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
        }

        .nav-link {
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none !important;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-1px);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #ffd89b, #19547b);
            border-radius: 2px;
        }

        .user-dropdown {
            transition: all 0.3s ease;
            border: none !important;
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .user-dropdown:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.3) !important;
        }

        .content-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
            border-radius: 16px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none !important;
            text-decoration: none !important;
            display: inline-block;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            text-decoration: none !important;
            color: white !important;
        }

        .membership-badge {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none !important;
        }

        .floating-shape {
            position: fixed;
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
            animation: float-up 20s infinite ease-in-out;
        }

        @keyframes float-up {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .mobile-menu {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        #userMenu {
            z-index: 999999 !important;
            position: fixed !important;
            right: 1rem !important;
            top: 4rem !important;
            min-width: 200px !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
        }

        /* Force all content cards to have lower z-index */
        .content-card, .stat-card, .glass-card {
            z-index: 1 !important;
            position: relative !important;
        }

        .fas {
            font-family: 'Font Awesome 6 Free' !important;
            font-weight: 900 !important;
        }

        .user-dropdown i {
            display: inline-block !important;
            visibility: visible !important;
        }

        .stat-card i {
            display: inline-block !important;
            visibility: visible !important;
        }

        .nav-link i {
            display: inline-block !important;
            visibility: visible !important;
        }

        .membership-badge i {
            display: inline-block !important;
            visibility: visible !important;
        }

        /* Ensure all Font Awesome icons are visible */
        .fa, .fas, .far, .fal, .fad, .fab {
            font-family: 'Font Awesome 6 Free' !important;
            font-weight: 900 !important;
            display: inline-block !important;
            visibility: visible !important;
        }

        /* Fix dropdown z-index issue - maximum priority */
        #userMenu {
            z-index: 2147483647 !important;
            position: fixed !important;
            right: 1rem !important;
            top: 4rem !important;
            transform: none !important;
        }

        /* Additional high z-index for dropdown container */
        .relative.z-50 {
            z-index: 2147483647 !important;
        }

        /* Ensure navbar is below dropdown */
        .navbar-custom {
            z-index: 1000 !important;
        }

        /* Force all content cards to have lower z-index */
        .content-card, .stat-card {
            position: relative !important;
            z-index: 1 !important;
        }

        /* Main content area */
        main {
            position: relative !important;
            z-index: 1 !important;
        }

        /* Body context */
        body {
            position: relative !important;
            z-index: 1 !important;
        }

        /* Ensure dropdown is above all content */
        .relative {
            position: relative !important;
        }

        /* Prevent content from overlapping dropdown */
        main {
            position: relative !important;
            z-index: 1 !important;
        }

        .fa-user:before {
            content: "\f007" !important;
        }

        .fa-chevron-down:before {
            content: "\f078" !important;
        }

        .fa-user-edit:before {
            content: "\f4ff" !important;
        }

        .fa-crown:before {
            content: "\f521" !important;
        }

        .fa-sign-out-alt:before {
            content: "\f2f5" !important;
        }

        .fa-tachometer-alt:before {
            content: "\f3fd" !important;
        }

        .fa-newspaper:before {
            content: "\f1ea" !important;
        }

        .fa-video:before {
            content: "\f03d" !important;
        }

        .fa-bars:before {
            content: "\f0c9" !important;
        }

        .fa-star:before {
            content: "\f005" !important;
        }

        .mobile-menu a {
            text-decoration: none !important;
            display: flex !important;
            align-items: center !important;
        }
    </style>
</head>
<body class="antialiased">
    <!-- Floating Background Elements -->
    <div class="floating-shape w-32 h-32 bg-purple-400" style="top: 10%; left: 5%; animation-delay: 0s;"></div>
    <div class="floating-shape w-24 h-24 bg-blue-400" style="top: 60%; right: 10%; animation-delay: 5s;"></div>
    <div class="floating-shape w-20 h-20 bg-indigo-400" style="bottom: 20%; left: 15%; animation-delay: 10s;"></div>

    <!-- Navigation -->
    <nav class="navbar-custom text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                                <i class="fas fa-crown text-white text-xl"></i>
                            </div>
                            <span class="text-xl font-bold">Membership App</span>
                        </a>
                    </div>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden md:ml-10 md:flex md:space-x-1">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>

                        @if(auth()->user()->membershipType)
                            <a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                                <i class="fas fa-newspaper mr-2"></i>Articles
                            </a>
                            <a href="{{ route('videos.index') }}" class="nav-link {{ request()->routeIs('videos.*') ? 'active' : '' }}">
                                <i class="fas fa-video mr-2"></i>Videos
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Right side menu -->
                <div class="flex items-center space-x-4">
                    <!-- Membership Status -->
                    @if(auth()->user()->membershipType)
                        <div class="hidden sm:block">
                            <span class="membership-badge">
                                <i class="fas fa-star mr-1"></i>{{ auth()->user()->membershipType->name }}
                            </span>
                        </div>
                    @endif

                    <!-- User Menu -->
                    <div class="relative">
                        <button onclick="toggleUserMenu()" class="user-dropdown flex items-center space-x-3 bg-white bg-opacity-20 hover:bg-opacity-30 px-4 py-2 rounded-lg text-white">
                            <div class="w-8 h-8 bg-white bg-opacity-30 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <span class="hidden sm:block font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="userMenu" class="hidden rounded-lg shadow-2xl bg-white text-gray-800">
                            <div class="p-4 border-b border-gray-200">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                        <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                        @if(auth()->user()->membershipType)
                                            <p class="text-xs text-purple-600 mt-1">
                                                <i class="fas fa-star mr-1"></i>{{ auth()->user()->membershipType->name }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="py-2">
                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors group">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-blue-200 transition-colors">
                                        <i class="fas fa-user-edit text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Profile Settings</p>
                                        <p class="text-xs text-gray-500">Manage your account</p>
                                    </div>
                                </a>

                                <a href="{{ route('membership.select') }}" class="flex items-center px-4 py-3 hover:bg-gray-50 transition-colors group">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-purple-200 transition-colors">
                                        <i class="fas fa-crown text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Membership</p>
                                        <p class="text-xs text-gray-500">Upgrade or change plan</p>
                                    </div>
                                </a>

                                <div class="border-t border-gray-100 my-2"></div>

                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center px-4 py-3 hover:bg-red-50 transition-colors group">
                                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-red-200 transition-colors">
                                            <i class="fas fa-sign-out-alt text-red-600"></i>
                                        </div>
                                        <div class="text-left">
                                            <p class="font-medium text-red-600">Sign Out</p>
                                            <p class="text-xs text-gray-500">Logout from your account</p>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button onclick="toggleMobileMenu()" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-md">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobileMenu" class="hidden md:hidden mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-100' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>

                @if(auth()->user()->membershipType)
                    <a href="{{ route('articles.index') }}" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('articles.*') ? 'bg-gray-100' : '' }}">
                        <i class="fas fa-newspaper mr-3"></i>Articles
                    </a>
                    <a href="{{ route('videos.index') }}" class="flex items-center px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('videos.*') ? 'bg-gray-100' : '' }}">
                        <i class="fas fa-video mr-3"></i>Videos
                    </a>
                @endif

                @if(auth()->user()->membershipType)
                    <div class="px-3 py-2">
                        <span class="membership-badge text-xs">
                            <i class="fas fa-star mr-1"></i>{{ auth()->user()->membershipType->name }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <script>
        function toggleUserMenu() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');

            // Ensure menu is properly positioned and clickable
            if (!menu.classList.contains('hidden')) {
                // Force menu to be above everything else
                menu.style.zIndex = '999999';
                menu.style.position = 'fixed';
                menu.style.right = '1rem';
                menu.style.top = '4rem';

                // Add click event to prevent menu from closing when clicking inside
                menu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            // Close user menu
            const userMenu = document.getElementById('userMenu');
            const userButton = event.target.closest('button[onclick*="toggleUserMenu"]');

            // Only close menu if clicking outside and not on a menu item
            if (userMenu && !userMenu.contains(event.target) && !userButton) {
                userMenu.classList.add('hidden');
            }

            // Close mobile menu
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileButton = event.target.closest('button[onclick*="toggleMobileMenu"]');

            if (mobileMenu && !mobileMenu.contains(event.target) && !mobileButton) {
                mobileMenu.classList.add('hidden');
            }
        });

        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate stat cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '0';
                        entry.target.style.transform = 'translateY(20px)';

                        setTimeout(() => {
                            entry.target.style.transition = 'all 0.6s ease';
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, 100);

                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            // Observe all stat cards
            document.querySelectorAll('.stat-card').forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>