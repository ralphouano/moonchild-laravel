@extends('layouts.app')

@section('title', 'Track Order #'.$order->id)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white shadow rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Order Tracking</h1>
                <p class="text-gray-600">Order #{{ $order->id }} • Status: <span class="font-semibold">{{ ucfirst($order->status) }}</span></p>
            </div>
            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center px-4 py-2 rounded-md text-white" style="background: linear-gradient(135deg,#f4005e,#b70d76)">
                Back to Order
            </a>
        </div>

        @if($order->tracking_number)
        <div class="mb-6 p-4 bg-pink-50 rounded-xl border border-pink-200">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-600">Tracking Number</div>
                    <div class="text-lg font-semibold text-pink-700">{{ $order->tracking_number }}</div>
                </div>
                <button onclick="window.open('https://www.jtexpress.com.ph/track?tn={{ $order->tracking_number }}','_blank')" class="px-4 py-2 rounded-md text-white" style="background: linear-gradient(135deg,#f4005e,#b70d76)">Track with Courier</button>
            </div>
        </div>
        @endif

        <div class="relative">
            <div class="absolute left-4 top-0 bottom-0 w-1 bg-pink-200 rounded"></div>
            <ul class="space-y-6">
                @forelse($trackingEntries as $entry)
                    <li class="relative pl-12">
                        <span class="absolute left-1.5 top-1 w-5 h-5 rounded-full border-4 border-white" style="background:#f4005e; box-shadow:0 0 0 3px rgba(244,0,94,.2)"></span>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <div class="flex items-center justify-between">
                                <div class="text-lg font-semibold text-gray-900">{{ ucwords(str_replace('_',' ', $entry->status)) }}</div>
                                <div class="text-sm text-gray-500">{{ optional($entry->tracked_at)->format('M d, Y g:i A') }}</div>
                            </div>
                            @if($entry->description)
                                <div class="mt-1 text-gray-700">{{ $entry->description }}</div>
                            @endif
                            <div class="mt-2 text-sm text-gray-500 flex gap-4">
                                @if($entry->location)
                                    <span><i class="fas fa-location-dot mr-1"></i>{{ $entry->location }}</span>
                                @endif
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="pl-12 text-gray-600">No tracking updates yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
