@extends('layouts.app')

@section('title', 'Resources & Learning - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Resources & Learning</h1>
            <p class="text-xl opacity-90 leading-relaxed">
                Explore articles, guides, and resources about disability support, well-being, and social development.
            </p>
        </div>
    </div>
</section>

<!-- Resource Categories -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Resource Library</h2>
            <p class="text-gray-600">Helpful materials for participants, families, and caregivers</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
            $resources = [
                ['icon' => 'file-text', 'color' => 'emerald', 'title' => 'Program Guides', 'description' => 'Detailed information about each program we offer'],
                ['icon' => 'video', 'color' => 'blue', 'title' => 'Video Tutorials', 'description' => 'Watch helpful videos about our services'],
                ['icon' => 'book', 'color' => 'purple', 'title' => 'Family Handbook', 'description' => 'Essential guide for families and caregivers'],
                ['icon' => 'calendar', 'color' => 'orange', 'title' => 'Event Calendar', 'description' => 'Upcoming events and activities']
            ];
            @endphp
            
            @foreach($resources as $resource)
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <div class="bg-{{ $resource['color'] }}-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-{{ $resource['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($resource['icon'] === 'file-text')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        @elseif($resource['icon'] === 'video')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        @elseif($resource['icon'] === 'book')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        @endif
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $resource['title'] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $resource['description'] }}</p>
                <button class="text-emerald-600 font-medium hover:text-emerald-700 transition-colors text-sm">
                    Download
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-gray-600">Quick answers to common questions</p>
        </div>

        <div class="space-y-6">
            @php
            $faqs = [
                ['question' => 'What ages do your programs serve?', 'answer' => 'Our programs are designed for adults aged 18 and older with intellectual and developmental disabilities.'],
                ['question' => 'How do I enroll in a program?', 'answer' => 'Start by submitting an enquiry through our contact form. Our team will schedule an initial consultation to discuss your needs and create a personalized plan.'],
                ['question' => 'Are your programs covered by insurance?', 'answer' => 'Many of our programs are covered by various insurance plans and funding sources. We work with families to explore all available options and will help navigate the funding process.'],
                ['question' => 'What is your staff-to-participant ratio?', 'answer' => 'We maintain low ratios to ensure personalized attention and quality care. Ratios vary by program but typically range from 1:3 to 1:6.'],
                ['question' => 'Can family members visit during program hours?', 'answer' => 'Yes! We encourage family involvement and welcome visits. We also host regular family events and provide updates on progress and achievements.']
            ];
            @endphp
            
            @foreach($faqs as $faq)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">{{ $faq['question'] }}</h3>
                <p class="text-gray-600">{{ $faq['answer'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- External Resources -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Helpful External Resources</h2>
            <p class="text-gray-600">Trusted organizations and resources for additional support</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
            $external = [
                ['name' => 'National Association for Developmental Disabilities', 'description' => 'Advocacy, research, and resources for individuals with developmental disabilities', 'url' => '#'],
                ['name' => 'Family Support Network', 'description' => 'Peer support and educational resources for families and caregivers', 'url' => '#'],
                ['name' => 'Disability Rights Advocacy', 'description' => 'Legal advocacy and rights information for individuals with disabilities', 'url' => '#'],
                ['name' => 'Community Living Alliance', 'description' => 'Resources for independent living and community integration', 'url' => '#']
            ];
            @endphp
            
            @foreach($external as $resource)
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $resource['name'] }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ $resource['description'] }}</p>
                    </div>
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </div>
                <a href="{{ $resource['url'] }}" class="text-emerald-600 font-medium hover:text-emerald-700 transition-colors text-sm">
                    Visit Website →
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">
            Have More Questions?
        </h2>
        <p class="text-lg text-gray-600 mb-8">
            Our team is always happy to provide more information and answer your questions.
        </p>
        <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors">
            Contact Us
        </a>
    </div>
</section>
@endsection
