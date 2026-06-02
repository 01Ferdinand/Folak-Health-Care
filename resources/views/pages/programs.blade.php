@extends('layouts.app')

@section('title', 'Programs & Services - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Our Programs & Services</h1>
            <p class="text-xl opacity-90 leading-relaxed">
                Comprehensive programs designed to support independence, well-being, and meaningful social connections for adults with intellectual and developmental disabilities.
            </p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white border-b sticky top-20 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-2 text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                <span class="font-medium">Filter by Category:</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @php
                $categories = [
                    ['value' => '', 'label' => 'All Programs'],
                    ['value' => 'life-skills', 'label' => 'Life Skills'],
                    ['value' => 'community', 'label' => 'Community'],
                    ['value' => 'therapy', 'label' => 'Therapy'],
                    ['value' => 'social', 'label' => 'Social'],
                    ['value' => 'wellness', 'label' => 'Wellness']
                ];
                @endphp
                
                @foreach($categories as $cat)
                <a href="{{ route('programs', ['category' => $cat['value']]) }}" 
                   class="px-4 py-2 rounded-lg font-medium transition-colors {{ (request('category') == $cat['value'] || (!request('category') && $cat['value'] == '')) ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $cat['label'] }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Programs Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-gray-600">
                Showing {{ $programs->count() }} {{ $programs->count() === 1 ? 'program' : 'programs' }}
            </p>
        </div>

        @if($programs->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach($programs as $program)
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-start justify-between mb-4">
                    <div class="text-5xl">{{ $program->icon ?? '📋' }}</div>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full uppercase">
                        {{ str_replace('-', ' ', $program->category) }}
                    </span>
                </div>
                
                <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $program->title }}</h3>
                <p class="text-gray-600 mb-6">{{ $program->description }}</p>
                
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-900 mb-3">Key Benefits:</h4>
                    <ul class="space-y-2">
                        @foreach($program->benefits as $benefit)
                        <li class="flex items-start text-sm text-gray-700">
                            <svg class="w-4 h-4 text-emerald-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>{{ $benefit }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-2 text-sm">Target Audience:</h4>
                    <p class="text-gray-700 text-sm">{{ $program->target_audience }}</p>
                </div>
                
                <a href="{{ route('contact') }}" class="block w-full text-center px-6 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
                    Apply / Enquire
                </a>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-600 text-lg">No programs found in this category.</p>
        </div>
        @endif
    </div>
</section>

<!-- How It Works -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How to Get Started</h2>
            <p class="text-lg text-gray-600">Simple steps to begin your journey with us</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            @php
            $steps = [
                ['step' => '1', 'title' => 'Submit Enquiry', 'description' => 'Fill out our contact form with your information and program interests'],
                ['step' => '2', 'title' => 'Initial Consultation', 'description' => 'Meet with our team to discuss needs, goals, and available programs'],
                ['step' => '3', 'title' => 'Personalized Plan', 'description' => 'Receive a tailored program plan designed specifically for you'],
                ['step' => '4', 'title' => 'Begin Program', 'description' => 'Start your journey toward independence and community connection']
            ];
            @endphp
            
            @foreach($steps as $step)
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                    {{ $step['step'] }}
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                <p class="text-gray-600 text-sm">{{ $step['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Ready to Join a Program?
        </h2>
        <p class="text-lg text-gray-600 mb-8">
            Our team is here to help you find the perfect program for your needs and goals.
        </p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-4 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
            Contact Us Today
        </a>
    </div>
</section>
@endsection
