@extends('layouts.admin')

@section('title', 'Order Tracking - #'.$order->id)

@section('content')
<div class="p-6">
    <div class="max-w-6xl mx-auto admin-card">
        <div class="admin-card-header">
            <div>
                <h1 class="text-2xl font-semibold">Order Tracking</h1>
                <p class="text-muted">Order #{{ $order->id }} • {{ $order->customer->full_name ?? 'Customer' }} • Status: {{ ucfirst($order->status) }}</p>
            </div>
            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline btn-sm">Back to Order</a>
        </div>

        <div class="admin-card-body grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl p-4 border">
                    <h3 class="font-semibold mb-3">Timeline</h3>
                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-1 bg-pink-200 rounded"></div>
                        <ul class="space-y-4">
                            @forelse($trackingEntries as $entry)
                                <li class="relative pl-12">
                                    <span class="absolute left-1.5 top-1 w-5 h-5 rounded-full border-4 border-white" style="background:#f4005e; box-shadow:0 0 0 3px rgba(244,0,94,.2)"></span>
                                    <div class="p-3 bg-gray-50 border rounded-lg">
                                        <div class="flex items-center justify-between">
                                            <div class="font-semibold">{{ ucwords(str_replace('_',' ', $entry->status)) }}</div>
                                            <div class="text-sm text-gray-500">{{ optional($entry->tracked_at)->format('M d, Y g:i A') }}</div>
                                        </div>
                                        <div class="text-gray-700">{{ $entry->description }}</div>
                                        <div class="text-sm text-gray-500 mt-1">{{ $entry->location }}</div>
                                    </div>
                                </li>
                            @empty
                                <li class="pl-12 text-gray-600">No tracking entries yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded-xl p-4 border">
                    <h3 class="font-semibold mb-3">Add Tracking Entry</h3>
                    <form method="POST" action="{{ route('admin.orders.tracking.entries.store', $order) }}">
                        @csrf
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium">Status</label>
                                <select name="status" class="w-full border rounded-md p-2">
                                    <option value="order_placed">Order Placed</option>
                                    <option value="payment_confirmed">Payment Confirmed</option>
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="in_transit">In Transit</option>
                                    <option value="out_for_delivery">Out for Delivery</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Location</label>
                                <input type="text" name="location" class="w-full border rounded-md p-2" placeholder="e.g. Pasig, NCR">
                            </div>
                            <div>
                                <label class="text-sm font-medium">Description</label>
                                <textarea name="description" rows="3" class="w-full border rounded-md p-2" placeholder="Update details..."></textarea>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Extra Metadata (optional JSON)</label>
                                <textarea name="metadata" rows="2" class="w-full border rounded-md p-2" placeholder='{"hub":"NCR", "agent":"123"}'></textarea>
                            </div>
                            <button class="btn btn-primary w-full" type="submit">Add Entry</button>
                        </div>
                    </form>
                    <hr class="my-4">
                    <h3 class="font-semibold mb-3">Update Tracking Info</h3>
                    <form method="POST" action="{{ route('admin.orders.tracking.update', $order) }}">
                        @csrf
                        @method('PATCH')
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium">Tracking Number</label>
                                <input type="text" name="tracking_number" class="w-full border rounded-md p-2" value="{{ $order->tracking_number }}">
                            </div>
                            <div>
                                <label class="text-sm font-medium">Carrier</label>
                                <input type="text" name="carrier" class="w-full border rounded-md p-2" value="{{ $order->carrier }}">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="text-sm font-medium">Shipped At</label>
                                    <input type="datetime-local" name="shipped_at" class="w-full border rounded-md p-2" value="{{ $order->shipped_at ? $order->shipped_at->format('Y-m-d\TH:i') : '' }}">
                                </div>
                                <div>
                                    <label class="text-sm font-medium">Delivered At</label>
                                    <input type="datetime-local" name="delivered_at" class="w-full border rounded-md p-2" value="{{ $order->delivered_at ? $order->delivered_at->format('Y-m-d\TH:i') : '' }}">
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-medium">Tracking Notes</label>
                                <textarea name="tracking_notes" rows="2" class="w-full border rounded-md p-2">{{ $order->tracking_notes }}</textarea>
                            </div>
                            <button class="btn btn-outline w-full" type="submit">Save Tracking</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
