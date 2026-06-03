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
                    Adult Social Day Program · Somerset, NJ
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                    Folak Healthcare<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-blue-600"> Where every adult belongs.</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-600 mb-8 leading-relaxed">
                    Helping adults with developmental and intellectual disabilities live meaningful, independent, and socially connected lives — through compassionate support and engaging programs.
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
                                <div class="text-2xl font-bold text-gray-900">80+</div>
                                <div class="text-sm text-gray-600">Individuals Served</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900">1:6</div>
                                <div class="text-sm text-gray-600">Group Ratio</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-100 p-3 rounded-lg">
                                <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-gray-900">6</div>
                                <div class="text-sm text-gray-600">NJ Counties</div>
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
                At Folak Healthcare, our social program is to empower adults with intellectual and developmental disabilities by providing innovative programs that promote independence, social engagement, personal well-being. <br>
                Through structured activities, community involvement, and skill-building programs, we work to enhance the physical and behavioural health of our participants while encouraging meaningful social connections. <br>
                We are dedicated to fostering a sense of achievement and self-sufficiency in every individual we serve.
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
                ['icon' => '🤝', 'title' => 'Respect & Compassion', 'description' => 'We approach every individual with empathy, respect, and understanding.'],
                ['icon' => '🌟', 'title' => 'Personal Growth', 'description' => 'Goals tailored to each person — celebrating progress, not perfection..'],
                ['icon' => '🎯', 'title' => 'Excellence', 'description' => 'We deliver high-quality, evidence-based programs and support.'],
                ['icon' => '💙', 'title' => 'Inclusion', 'description' => 'We create welcoming spaces where everyone belongs and thrives.'],
                ['icon' => '🤝', 'title' => 'Community Integration', 'description' => 'Real participation in the wider community through outings, work, and play.'],
                ['icon' => '🌟', 'title' => 'Empowerment', 'description' => 'We equip every adult with the tools, voice, and confidence to lead their own life.'],
                ['icon' => '🎯', 'title' => 'Independence', 'description' => 'Daily routines and skill-building that nurture self-reliance and choice.'],
                ['icon' => '💙', 'title' => 'Safe & Structured Support', 'description' => 'A reliable environment with clear routines and trained, caring staff.']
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
        <div class="text-center mb-12 items-center justify-center">
            <p class="text-lg text-gray-700">How it works</p>
            <h2 class="text-3xl md:text-4xl font-bold text-blue-800 mb-4">A journey built with you</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @php
            $testimonials = [
                ['number' => '01', 'title' => 'Welcome & Discovery', 'content' => 'We meet to learn about goals, interests, support needs, and what makes each person unique.'],
                ['number' => '02', 'title' => 'Personalized Plan', 'content' => 'Together with families, we build a plan focused on growth, joy, and independence.'],
                ['number' => '03', 'title' => 'Engaging Daily Programs', 'content' => 'Activities, community outings, and skill-building tailored to each participant.'],
                ['number' => '04', 'title' => 'Ongoing Growth', 'content' => 'We celebrate milestones, adapt to changes, and keep building meaningful lives.']
            ];
            @endphp
            
            @foreach($testimonials as $testimonial)
            <div class="bg-white rounded-xl shadow-md p-6 relative">
                <div class="bg-emerald-500 rounded-full w-10 h-10 flex items-center justify-center text-1.5xl text-gray-900 mb-1">{{ $testimonial['number'] }}</div>
                <div>
                    <div class="font-bold text-lg text-gray-900 py-3">{{ $testimonial['title'] }}</div>
                </div>
                <p class="text-gray-700 mb-6 italic">{{ $testimonial['content'] }}</p>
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
