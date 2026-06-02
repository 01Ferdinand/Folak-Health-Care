@extends('layouts.app')

@section('title', 'Manage Enquiries - Admin - Folak Healthcare')

@section('content')
<!-- Header -->
<div class="bg-gradient-to-r from-emerald-600 to-blue-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">Manage Enquiries</h1>
                <p class="text-lg opacity-90">View and respond to enquiries</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 bg-white/20 hover:bg-white/30 rounded-lg font-medium transition-colors">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Filter Buttons -->
    <div class="mb-6 flex flex-wrap gap-2">
        @php
        $statuses = [
            '' => 'All',
            'new' => 'New',
            'contacted' => 'Contacted',
            'resolved' => 'Resolved'
        ];
        @endphp
        
        @foreach($statuses as $value => $label)
        <a href="{{ route('admin.enquiries', ['status' => $value]) }}" 
           class="px-4 py-2 rounded-lg font-medium transition-colors capitalize {{ request('status') == $value || (!request('status') && $value == '') ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>

    <!-- Enquiries List -->
    @if($enquiries->count() > 0)
    <div class="space-y-4">
        @foreach($enquiries as $enquiry)
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <div class="flex items-center space-x-3 mb-2">
                                <h3 class="text-xl font-semibold text-gray-900">{{ $enquiry->name }}</h3>
                                @if($enquiry->status === 'new')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">New</span>
                                @elseif($enquiry->status === 'contacted')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Contacted</span>
                                @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Resolved</span>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-4 text-sm text-gray-600">
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <a href="mailto:{{ $enquiry->email }}" class="hover:text-emerald-600">{{ $enquiry->email }}</a>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <a href="tel:{{ $enquiry->phone }}" class="hover:text-emerald-600">{{ $enquiry->phone }}</a>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span>{{ $enquiry->created_at->format('M j, Y g:i A') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="text-sm font-medium text-gray-700 mb-1">Program of Interest:</p>
                        <p class="text-gray-900">{{ $enquiry->program_of_interest }}</p>
                    </div>

                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-1">Message:</p>
                        <p class="text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $enquiry->message }}</p>
                    </div>

                    @if($enquiry->admin_notes)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-1">Admin Notes:</p>
                        <p class="text-gray-700 bg-blue-50 p-3 rounded-lg border-l-4 border-blue-500">{{ $enquiry->admin_notes }}</p>
                    </div>
                    @endif
                </div>

                <div class="flex lg:flex-col gap-2">
                    <!-- Update Status Form -->
                    <form method="POST" action="{{ route('admin.enquiries.update-status', $enquiry) }}" class="flex flex-col gap-2">
                        @csrf
                        @method('PUT')
                        
                        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="contacted" {{ $enquiry->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="resolved" {{ $enquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        
                        <textarea name="admin_notes" placeholder="Admin notes..." rows="2" class="px-3 py-2 border border-gray-300 rounded-lg text-sm resize-none">{{ $enquiry->admin_notes }}</textarea>
                        
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                            Update
                        </button>
                    </form>

                    <!-- Delete Form -->
                    <form method="POST" action="{{ route('admin.enquiries.delete', $enquiry) }}" onsubmit="return confirm('Are you sure you want to delete this enquiry?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 border-2 border-red-300 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $enquiries->links() }}
    </div>
    @else
    <div class="bg-white rounded-xl shadow-md p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <p class="text-gray-600 text-lg">No enquiries found</p>
    </div>
    @endif
</div>
@endsection
