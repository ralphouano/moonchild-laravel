@extends('layouts.admin')

@section('title', 'Staff Member Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <a href="{{ route('admin.staff.index') }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 mr-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Staff Member Details</h1>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.staff.edit', $staff) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Staff Member
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                    <div class="text-center">
                        <div class="mx-auto h-24 w-24 rounded-full bg-gray-300 dark:bg-gray-600 flex items-center justify-center mb-4">
                            <span class="text-2xl font-bold text-gray-700 dark:text-gray-300">
                                {{ strtoupper(substr($staff->first_name, 0, 1) . substr($staff->last_name, 0, 1)) }}
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                            {{ $staff->full_name }}
                        </h2>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full 
                            {{ $staff->role === 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                            {{ ucfirst($staff->role) }}
                        </span>
                    </div>
                    
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                            <span class="text-gray-900 dark:text-white">{{ $staff->email }}</span>
                        </div>
                        
                        @if($staff->phone_number)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-gray-900 dark:text-white">{{ $staff->phone_number }}</span>
                        </div>
                        @endif
                        
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-gray-900 dark:text-white">Member since {{ $staff->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Personal Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">First Name</label>
                            <p class="text-gray-900 dark:text-white">{{ $staff->first_name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Last Name</label>
                            <p class="text-gray-900 dark:text-white">{{ $staff->last_name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email</label>
                            <p class="text-gray-900 dark:text-white">{{ $staff->email }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Role</label>
                            <p class="text-gray-900 dark:text-white">{{ ucfirst($staff->role) }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Phone Number</label>
                            <p class="text-gray-900 dark:text-white">{{ $staff->phone_number ?? 'Not provided' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email Verified</label>
                            <p class="text-gray-900 dark:text-white">
                                @if($staff->hasVerifiedEmail())
                                    <span class="text-green-600 dark:text-green-400">✓ Verified</span>
                                @else
                                    <span class="text-red-600 dark:text-red-400">✗ Not verified</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($staff->address || $staff->city || $staff->state || $staff->postal_code || $staff->country)
                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-900 dark:text-white mb-3">Address Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($staff->address)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Address</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->address }}</p>
                            </div>
                            @endif
                            
                            @if($staff->city)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">City</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->city }}</p>
                            </div>
                            @endif
                            
                            @if($staff->state)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">State</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->state }}</p>
                            </div>
                            @endif
                            
                            @if($staff->postal_code)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Postal Code</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->postal_code }}</p>
                            </div>
                            @endif
                            
                            @if($staff->country)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Country</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->country }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <div class="mt-6">
                        <h4 class="text-md font-medium text-gray-900 dark:text-white mb-3">Account Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Created At</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Last Updated</label>
                                <p class="text-gray-900 dark:text-white">{{ $staff->updated_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
