@extends('layouts.app')

@section('title', $program->title . ' - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <div class="flex items-center space-x-3 mb-4">
                <div class="text-6xl">{{ $program->icon ?? '📋' }}</div>
                <span class="px-4 py-2 bg-white/20 rounded-full text-sm font-semibold uppercase">
                    {{ str_replace('-', ' ', $program->category) }}
                </span>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold mb-6">{{ $program->title }}</h1>
            <p class="text-xl opacity-90 leading-relaxed">
                {{ $program->description }}
            </p>
        </div>
    </div>
</section>

<!-- Program Details -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Key Benefits -->
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Key Benefits</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($program->benefits as $benefit)
                        <div class="flex items-start space-x-3 bg-emerald-50 p-4 rounded-lg">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">{{ $benefit }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Target Audience -->
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Who Is This For?</h2>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg">
                        <p class="text-gray-700 text-lg">{{ $program->target_audience }}</p>
                    </div>
                </div>

                <!-- Program Features -->
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Program Features</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-md p-6">
                            <svg class="w-10 h-10 text-emerald-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Small Group Settings</h3>
                            <p class="text-gray-600 text-sm">Low participant-to-staff ratios ensure personalized attention and support</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-md p-6">
                            <svg class="w-10 h-10 text-emerald-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Personalized Plans</h3>
                            <p class="text-gray-600 text-sm">Individualized program plans tailored to each participant's goals and needs</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-md p-6">
                            <svg class="w-10 h-10 text-emerald-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Expert Staff</h3>
                            <p class="text-gray-600 text-sm">Experienced professionals trained in disability support and care</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-md p-6">
                            <svg class="w-10 h-10 text-emerald-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Progress Tracking</h3>
                            <p class="text-gray-600 text-sm">Regular assessments and updates to monitor growth and celebrate achievements</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Enquire Card -->
                <div class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white rounded-xl shadow-xl p-8 mb-6 sticky top-24">
                    <h3 class="text-2xl font-bold mb-4">Interested in This Program?</h3>
                    <p class="mb-6 opacity-90">
                        Contact us to learn more about enrollment, scheduling, and how we can support you or your loved one.
                    </p>
                    <a href="{{ route('contact') }}" class="block w-full text-center px-6 py-4 bg-white text-emerald-700 rounded-lg font-medium hover:bg-gray-100 transition-colors shadow-md hover:shadow-lg">
                        Send an Enquiry
                    </a>
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <p class="text-sm font-medium mb-3">Quick Contact</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                                <span>(555) 123-4567</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <span>info@folakhealthcare.org</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Programs -->
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Related Programs</h3>
                    <div class="space-y-3">
                        <a href="{{ route('programs') }}" class="block p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <p class="text-sm font-medium text-gray-900">View All Programs</p>
                            <p class="text-xs text-gray-600 mt-1">Explore our complete range of services</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Ready to Get Started?
        </h2>
        <p class="text-lg text-gray-600 mb-8">
            Our team is here to answer your questions and help you enroll in {{ $program->title }}.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-4 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
                Contact Us Today
            </a>
            <a href="{{ route('programs') }}" class="inline-block px-8 py-4 border-2 border-emerald-600 text-emerald-700 rounded-lg font-medium hover:bg-emerald-50 transition-colors">
                Browse All Programs
            </a>
        </div>
    </div>
</section>
@endsection
