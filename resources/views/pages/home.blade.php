@extends('layouts.app')

@section('title', 'Home - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-emerald-50 via-blue-50 to-white py-20 md:py-32 overflow-hidden">
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-400 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-400 rounded-full blur-3xl"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-medium mb-6">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    Empowering Lives Since 2015
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                    Building Brighter Futures Through
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-blue-600"> Community & Care</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-600 mb-8 leading-relaxed">
                    Folak Healthcare provides compassionate, person-centered programs for adults with intellectual and developmental disabilities, fostering independence, well-being, and meaningful social connections.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('programs') }}" class="inline-flex items-center justify-center px-8 py-4 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
                        Explore Programs
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-emerald-600 text-emerald-700 rounded-lg font-medium hover:bg-emerald-50 transition-colors">
                        Get Support
                    </a>
                </div>
            </div>
            
            <div class="relative">
                <div class="bg-gradient-to-br from-emerald-500 to-blue-600 rounded-2xl p-8 shadow-2xl">
                    <div class="bg-white rounded-xl p-6 space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="bg-emerald-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900">500+</div>
                                <div class="text-sm text-gray-600">Participants Served</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900">15+</div>
                                <div class="text-sm text-gray-600">Programs Offered</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900">25+</div>
                                <div class="text-sm text-gray-600">Dedicated Staff</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Statement -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
            <p class="text-lg text-gray-700 leading-relaxed">
                At Folak Healthcare, we are dedicated to empowering adults with intellectual and developmental disabilities to achieve their fullest potential. Through comprehensive programs, therapeutic support, and community engagement, we promote independence, personal growth, and social inclusion in a safe, nurturing environment.
            </p>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Core Values</h2>
            <p class="text-lg text-gray-600">The principles that guide everything we do</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $values = [
                ['icon' => '🤝', 'title' => 'Compassion', 'description' => 'We approach every individual with empathy, respect, and understanding.'],
                ['icon' => '🌟', 'title' => 'Empowerment', 'description' => 'We believe in unlocking potential and fostering independence.'],
                ['icon' => '🎯', 'title' => 'Excellence', 'description' => 'We deliver high-quality, evidence-based programs and support.'],
                ['icon' => '💙', 'title' => 'Inclusion', 'description' => 'We create welcoming spaces where everyone belongs and thrives.']
            ];
            @endphp
            
            @foreach($values as $value)
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <div class="text-4xl mb-3">{{ $value['icon'] }}</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $value['title'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $value['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What People Say</h2>
            <p class="text-lg text-gray-600">Real stories from our community</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
            $testimonials = [
                ['name' => 'Sarah Mitchell', 'role' => 'Parent & Caregiver', 'content' => 'Folak Healthcare has transformed my son\'s life. The Independent Living Skills program gave him the confidence to do things I never thought possible. The staff truly care about each individual\'s growth.'],
                ['name' => 'Michael Chen', 'role' => 'Program Participant', 'content' => 'I love coming to the Community Engagement activities. I\'ve made so many friends and learned new skills. The team makes everyone feel welcome and supported.'],
                ['name' => 'Rebecca Thompson', 'role' => 'Family Member', 'content' => 'The therapeutic support services have been invaluable for my sister. The personalized approach and professional care have helped her achieve goals we set together. Highly recommend Folak Healthcare.']
            ];
            @endphp
            
            @foreach($testimonials as $testimonial)
            <div class="bg-white rounded-xl shadow-md p-6 relative">
                <div class="text-5xl text-emerald-200 mb-4">"</div>
                <p class="text-gray-700 mb-6 italic">{{ $testimonial['content'] }}</p>
                <div>
                    <div class="font-semibold text-gray-900">{{ $testimonial['name'] }}</div>
                    <div class="text-sm text-gray-600">{{ $testimonial['role'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-emerald-600 to-blue-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Get Started?</h2>
        <p class="text-xl mb-8 opacity-90">
            Join our supportive community and discover programs tailored to your needs.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-4 bg-white text-emerald-700 rounded-lg font-medium hover:bg-gray-100 transition-colors shadow-lg">
                Contact Us Today
            </a>
            <a href="{{ route('programs') }}" class="inline-block px-8 py-4 border-2 border-white text-white rounded-lg font-medium hover:bg-white/10 transition-colors">
                Explore Programs
            </a>
        </div>
    </div>
</section>
@endsection
