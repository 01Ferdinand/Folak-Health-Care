@extends('layouts.app')

@section('title', 'Contact Us - Folak Healthcare')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-emerald-600 to-blue-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">Get in Touch</h1>
            <p class="text-xl opacity-90 leading-relaxed">
                We're here to answer your questions and help you get started on your journey with Folak Healthcare.
            </p>
        </div>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Contact Information -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Address</h3>
                                <p class="text-gray-600 text-sm">
                                    123 Wellness Avenue<br>
                                    Healthcare District<br>
                                    City, State 12345
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Phone</h3>
                                <p class="text-gray-600 text-sm">(555) 123-4567</p>
                                <p class="text-gray-500 text-xs mt-1">Mon-Fri: 8am - 6pm</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg class="w-6 h-6 text-emerald-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                                <p class="text-gray-600 text-sm">info@folakhealthcare.org</p>
                                <p class="text-gray-500 text-xs mt-1">We respond within 24 hours</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-50 to-blue-50 rounded-xl shadow-md p-6">
                    <h3 class="font-semibold text-gray-900 mb-3">Quick Response</h3>
                    <p class="text-gray-700 text-sm mb-4">
                        Our team typically responds to enquiries within 1-2 business days. For urgent matters, please call us directly.
                    </p>
                    <div class="bg-white rounded-lg p-3 text-sm text-gray-700">
                        <strong>Crisis Support:</strong> If you're experiencing a crisis, please call our 24/7 helpline at (555) 999-8888
                    </div>
                </div>
            </div>

            <!-- Enquiry Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Send Us an Enquiry</h2>
                    
                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name" required value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
                                placeholder="John Doe">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" required value="{{ old('email') }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
                                    placeholder="john@example.com">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Phone Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
                                    placeholder="(555) 123-4567">
                            </div>
                        </div>

                        <div>
                            <label for="program_of_interest" class="block text-sm font-medium text-gray-700 mb-2">
                                Program of Interest <span class="text-red-500">*</span>
                            </label>
                            <select id="program_of_interest" name="program_of_interest" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors">
                                <option value="">-- Select a Program --</option>
                                <option value="Independent Living Skills" {{ old('program_of_interest') == 'Independent Living Skills' ? 'selected' : '' }}>Independent Living Skills</option>
                                <option value="Community Engagement Program" {{ old('program_of_interest') == 'Community Engagement Program' ? 'selected' : '' }}>Community Engagement Program</option>
                                <option value="Therapeutic Support Services" {{ old('program_of_interest') == 'Therapeutic Support Services' ? 'selected' : '' }}>Therapeutic Support Services</option>
                                <option value="Social Skills Development" {{ old('program_of_interest') == 'Social Skills Development' ? 'selected' : '' }}>Social Skills Development</option>
                                <option value="Health & Wellness Program" {{ old('program_of_interest') == 'Health & Wellness Program' ? 'selected' : '' }}>Health & Wellness Program</option>
                                <option value="Creative Arts & Expression" {{ old('program_of_interest') == 'Creative Arts & Expression' ? 'selected' : '' }}>Creative Arts & Expression</option>
                                <option value="General Enquiry" {{ old('program_of_interest') == 'General Enquiry' ? 'selected' : '' }}>General Enquiry</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                                Message <span class="text-red-500">*</span>
                            </label>
                            <textarea id="message" name="message" required rows="6"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors resize-none"
                                placeholder="Tell us about your needs, questions, or how we can help...">{{ old('message') }}</textarea>
                        </div>

                        <div class="bg-blue-50 rounded-lg p-4 text-sm text-gray-700">
                            <strong>Privacy Note:</strong> Your information will be kept confidential and only used to respond to your enquiry. We respect your privacy and will never share your details without your consent.
                        </div>

                        <button type="submit"
                            class="w-full px-8 py-4 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
                            Submit Enquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
