<nav class="bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2 group">
                <div class="bg-gradient-to-br from-emerald-500 to-blue-600 p-2 rounded-lg group-hover:scale-105 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-xl font-bold text-gray-900">Folak Healthcare</div>
                    <div class="text-xs text-gray-600">Empowering Lives</div>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    Home
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    About
                </a>
                <a href="{{ route('programs') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('programs*') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    Programs
                </a>
                <a href="{{ route('resources') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('resources') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    Resources
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('contact') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                    Contact
                </a>
                
                @auth
                <a href="{{ route('admin.dashboard') }}" class="ml-4 px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                    Admin
                </a>
                @else
                <a href="{{ route('contact') }}" class="ml-4 px-6 py-2 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors">
                    Get Started
                </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div x-show="open" x-cloak class="md:hidden py-4 border-t">
            <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                Home
            </a>
            <a href="{{ route('about') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('about') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                About
            </a>
            <a href="{{ route('programs') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('programs*') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                Programs
            </a>
            <a href="{{ route('resources') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('resources') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                Resources
            </a>
            <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('contact') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-700 hover:bg-gray-100' }}">
                Contact
            </a>
            
            @auth
            <a href="{{ route('admin.dashboard') }}" class="block mt-2 px-4 py-3 bg-blue-600 text-white rounded-lg font-medium text-center hover:bg-blue-700 transition-colors">
                Admin Dashboard
            </a>
            @else
            <a href="{{ route('contact') }}" class="block mt-2 px-4 py-3 bg-emerald-600 text-white rounded-lg font-medium text-center hover:bg-emerald-700 transition-colors">
                Get Started
            </a>
            @endauth
        </div>
    </div>
</nav>
