@extends('layouts.app')

@section('title', 'Edit Program - Admin - Folak Healthcare')

@section('content')
<!-- Header -->
<div class="bg-gradient-to-r from-emerald-600 to-blue-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Edit Program</h1>
                <p class="text-lg opacity-90">Update program details</p>
            </div>
            <a href="{{ route('admin.programs') }}" class="px-6 py-2 bg-white/20 hover:bg-white/30 rounded-lg font-medium transition-colors">
                ← Back to Programs
            </a>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-xl shadow-md p-8">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Program Title <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" required value="{{ old('title', $program->title) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
                    placeholder="e.g., Independent Living Skills">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea id="description" name="description" required rows="4"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors resize-none"
                    placeholder="Detailed description of the program...">{{ old('description', $program->description) }}</textarea>
            </div>

            <!-- Benefits -->
            <div x-data="{ benefits: {{ json_encode(old('benefits', $program->benefits)) }} }">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Key Benefits <span class="text-red-500">*</span>
                </label>
                <template x-for="(benefit, index) in benefits" :key="index">
                    <div class="flex gap-2 mb-2">
                        <input type="text" :name="'benefits[' + index + ']'" x-model="benefits[index]" required
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
                            placeholder="Enter a benefit...">
                        <button type="button" @click="benefits.splice(index, 1)" x-show="benefits.length > 1"
                            class="px-4 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition-colors">
                            Remove
                        </button>
                    </div>
                </template>
                <button type="button" @click="benefits.push('')"
                    class="mt-2 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition-colors text-sm font-medium">
                    + Add Benefit
                </button>
            </div>

            <!-- Target Audience -->
            <div>
                <label for="target_audience" class="block text-sm font-medium text-gray-700 mb-2">
                    Target Audience <span class="text-red-500">*</span>
                </label>
                <textarea id="target_audience" name="target_audience" required rows="2"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors resize-none"
                    placeholder="Who is this program designed for?">{{ old('target_audience', $program->target_audience) }}</textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    Category <span class="text-red-500">*</span>
                </label>
                <select id="category" name="category" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors">
                    <option value="">-- Select Category --</option>
                    <option value="life-skills" {{ old('category', $program->category) == 'life-skills' ? 'selected' : '' }}>Life Skills</option>
                    <option value="community" {{ old('category', $program->category) == 'community' ? 'selected' : '' }}>Community</option>
                    <option value="therapy" {{ old('category', $program->category) == 'therapy' ? 'selected' : '' }}>Therapy</option>
                    <option value="social" {{ old('category', $program->category) == 'social' ? 'selected' : '' }}>Social</option>
                    <option value="wellness" {{ old('category', $program->category) == 'wellness' ? 'selected' : '' }}>Wellness</option>
                </select>
            </div>

            <!-- Icon -->
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                    Icon (Emoji)
                </label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $program->icon) }}" maxlength="10"
                    class="w-32 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors text-3xl text-center"
                    placeholder="🏠">
                <p class="text-sm text-gray-500 mt-1">Enter an emoji to represent this program</p>
            </div>

            <!-- Display Order -->
            <div>
                <label for="display_order" class="block text-sm font-medium text-gray-700 mb-2">
                    Display Order
                </label>
                <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $program->display_order) }}" min="0"
                    class="w-32 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors">
                <p class="text-sm text-gray-500 mt-1">Lower numbers appear first (0 = highest priority)</p>
            </div>

            <!-- Is Active -->
            <div class="flex items-center">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $program->is_active) ? 'checked' : '' }}
                    class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                    Active (visible on website)
                </label>
            </div>

            <!-- Submit Buttons -->
            <div class="flex gap-4 pt-4 border-t">
                <button type="submit"
                    class="px-8 py-3 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg">
                    Update Program
                </button>
                <a href="{{ route('admin.programs') }}"
                    class="px-8 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
