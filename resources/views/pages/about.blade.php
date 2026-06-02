@extends('layouts.app')

@section('title', 'About Us - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">About Folak Healthcare</h1>
            <p class="text-xl opacity-90 leading-relaxed">
                We are committed to creating a world where every individual, regardless of ability, has the opportunity to thrive, connect, and lead a fulfilling life.
            </p>
        </div>
    </div>
</section>

<!-- Full Mission Statement -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <div class="space-y-4">
                    <p class="text-gray-700">
                        Folak Healthcare is dedicated to empowering adults with intellectual and developmental disabilities through comprehensive, person-centered programs that promote independence, well-being, and social inclusion.
                    </p>
                    <p class="text-gray-700">
                        We believe that every individual deserves access to quality support services that honor their unique strengths, aspirations, and potential. Our holistic approach combines therapeutic interventions, life skills development, community engagement, and creative expression to foster personal growth and meaningful connections.
                    </p>
                    <p class="text-gray-700">
                        Through compassionate care, evidence-based practices, and a deep commitment to dignity and respect, we create opportunities for individuals to achieve their goals, build lasting relationships, and participate fully in their communities.
                    </p>
                </div>
            </div>
            <div class="bg-gradient-to-br from-emerald-100 to-blue-100 rounded-2xl p-8">
                <div class="space-y-6">
                    @php
                    $items = [
                        ['title' => 'Our Vision', 'text' => 'A world where all individuals with disabilities live with dignity, purpose, and full inclusion.'],
                        ['title' => 'Our Promise', 'text' => 'To provide unwavering support, celebrate every achievement, and honor individual choice.'],
                        ['title' => 'Our Approach', 'text' => 'Person-centered, strengths-based, and rooted in respect, empowerment, and inclusion.']
                    ];
                    @endphp
                    
                    @foreach($items as $item)
                    <div class="flex items-start space-x-4">
                        <div class="bg-white p-3 rounded-lg shadow-md">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $item['title'] }}</h3>
                            <p class="text-gray-700 text-sm">{{ $item['text'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Philosophy -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Philosophy</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                Our approach is grounded in core principles that shape every program, interaction, and decision
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
            $philosophies = [
                ['title' => 'Person-Centered Care', 'description' => 'We recognize that each individual is unique. Our programs are tailored to personal goals, preferences, and needs, ensuring everyone receives the support that works best for them.'],
                ['title' => 'Safety & Support', 'description' => 'We provide a safe, nurturing environment where individuals feel valued, protected, and empowered to take healthy risks and explore new opportunities.'],
                ['title' => 'Goal-Oriented Growth', 'description' => 'We work collaboratively to set meaningful goals and celebrate progress, no matter how small. Every achievement is a step toward greater independence.'],
                ['title' => 'Compassionate Engagement', 'description' => 'Our team approaches every interaction with empathy, patience, and respect, building trust and authentic relationships.'],
                ['title' => 'Evidence-Based Practices', 'description' => 'We utilize proven methodologies and stay current with research to deliver effective, high-quality programs and interventions.'],
                ['title' => 'Holistic Well-being', 'description' => 'We address physical, emotional, social, and cognitive needs, recognizing that true wellness encompasses all aspects of life.']
            ];
            @endphp
            
            @foreach($philosophies as $philosophy)
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <h3 class="text-xl font-semibold text-gray-900 mb-3">{{ $philosophy['title'] }}</h3>
                <p class="text-gray-600">{{ $philosophy['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Organization Background -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-8 text-center">Our Story</h2>
            <div class="space-y-6">
                <p class="text-gray-700">
                    Founded in 2015, Folak Healthcare began with a simple yet powerful vision: to create inclusive programs where adults with intellectual and developmental disabilities could find community, purpose, and pathways to independence.
                </p>
                <p class="text-gray-700">
                    What started as a small day program serving 12 participants has grown into a comprehensive network of services supporting over 500 individuals and their families. Our expansion reflects not just organizational growth, but the trust our community has placed in our mission and approach.
                </p>
                <p class="text-gray-700">
                    Today, Folak Healthcare offers a diverse range of programs—from life skills training and therapeutic support to creative arts and community engagement—all designed to meet individuals where they are and support them on their unique journey.
                </p>
                <p class="text-gray-700">
                    Our team of dedicated professionals, including therapists, counselors, life skills specialists, and support staff, brings decades of combined experience and an unwavering commitment to making a difference in the lives of those we serve.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Staff Overview -->
<section class="py-16 bg-gradient-to-br from-emerald-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
            <p class="text-lg text-gray-600">
                Dedicated professionals committed to empowering lives
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
            $staff = [
                ['name' => 'Dr. Emily Rodriguez', 'role' => 'Clinical Director', 'bio' => 'Dr. Rodriguez brings over 15 years of experience in developmental disabilities and therapeutic interventions. She is passionate about empowering individuals to reach their full potential.'],
                ['name' => 'James Patterson', 'role' => 'Community Engagement Coordinator', 'bio' => 'James specializes in creating inclusive community programs and fostering meaningful connections. His dedication to social inclusion has helped hundreds of participants build lasting friendships.'],
                ['name' => 'Maria Santos', 'role' => 'Life Skills Specialist', 'bio' => 'With a background in occupational therapy, Maria designs practical, person-centered programs that enhance independence and daily living capabilities.'],
                ['name' => 'David Lee', 'role' => 'Wellness & Activities Director', 'bio' => 'David creates engaging wellness programs that promote physical health, mental well-being, and creative expression for all participants.']
            ];
            @endphp
            
            @foreach($staff as $member)
            <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                <div class="w-24 h-24 bg-gradient-to-br from-emerald-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-3xl font-bold">
                    {{ substr($member['name'], 0, 1) }}{{ substr(explode(' ', $member['name'])[1] ?? '', 0, 1) }}
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $member['name'] }}</h3>
                <p class="text-emerald-600 font-medium text-sm mb-3">{{ $member['role'] }}</p>
                <p class="text-gray-600 text-sm">{{ $member['bio'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
            Join Our Community
        </h2>
        <p class="text-lg text-gray-600 mb-8">
            Whether you're seeking support for yourself or a loved one, or interested in partnering with us, we'd love to hear from you.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="inline-block px-8 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors">
                Get in Touch
            </a>
            <a href="{{ route('programs') }}" class="inline-block px-8 py-3 border-2 border-emerald-600 text-emerald-700 rounded-lg font-medium hover:bg-emerald-50 transition-colors">
                Explore Programs
            </a>
        </div>
    </div>
</section>
@endsection
