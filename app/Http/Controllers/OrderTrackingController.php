<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTracking;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class OrderTrackingController extends Controller
{
    /**
     * Track an order by tracking number.
     */
    public function track(Request $request): JsonResponse
    {
        $request->validate([
            'tracking_number' => 'required|string',
        ]);

        $order = Order::where('tracking_number', $request->tracking_number)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found with this tracking number'
            ], 404);
        }

        $trackingEntries = $order->trackingEntries()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'tracking_number' => $order->tracking_number,
                'status' => $order->status,
                'status_info' => $order->getTrackingStatusInfo(),
                'carrier' => $order->carrier,
                'shipped_at' => $order->shipped_at,
                'delivered_at' => $order->delivered_at,
                'shipping_address' => $order->shipping_address,
            ],
            'tracking_history' => $trackingEntries->map(function ($entry) {
                return [
                    'status' => $entry->status,
                    'description' => $entry->description,
                    'location' => $entry->location,
                    'tracked_at' => $entry->tracked_at,
                    'metadata' => $entry->metadata,
                ];
            })
        ]);
    }

    /**
     * Get tracking information for a user's order.
     */
    public function show(Order $order): JsonResponse
    {
        // Check if user owns this order
        if ($order->customer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only track your own orders'
            ], 403);
        }

        $trackingEntries = $order->trackingEntries()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'tracking_number' => $order->tracking_number,
                'status' => $order->status,
                'status_info' => $order->getTrackingStatusInfo(),
                'carrier' => $order->carrier,
                'shipped_at' => $order->shipped_at,
                'delivered_at' => $order->delivered_at,
                'can_be_tracked' => $order->canBeTracked(),
            ],
            'tracking_history' => $trackingEntries->map(function ($entry) {
                return [
                    'status' => $entry->status,
                    'description' => $entry->description,
                    'location' => $entry->location,
                    'tracked_at' => $entry->tracked_at,
                    'metadata' => $entry->metadata,
                ];
            })
        ]);
    }

    /**
     * Add a tracking entry (Admin only).
     */
    public function addTrackingEntry(Request $request, Order $order): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can add tracking entries'
            ], 403);
        }

        $request->validate([
            'status' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'location' => 'nullable|string|max:255',
            'metadata' => 'nullable|array',
        ]);

        $trackingEntry = $order->addTrackingEntry(
            $request->status,
            $request->description,
            $request->location,
            $request->metadata ?? []
        );

        return response()->json([
            'success' => true,
            'message' => 'Tracking entry added successfully',
            'tracking_entry' => [
                'id' => $trackingEntry->id,
                'status' => $trackingEntry->status,
                'description' => $trackingEntry->description,
                'location' => $trackingEntry->location,
                'tracked_at' => $trackingEntry->tracked_at,
                'metadata' => $trackingEntry->metadata,
            ]
        ], 201);
    }

    /**
     * Update order tracking information (Admin only).
     */
    public function updateTracking(Request $request, Order $order): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can update tracking information'
            ], 403);
        }

        $request->validate([
            'tracking_number' => 'nullable|string|max:255',
            'carrier' => 'nullable|string|max:255',
            'shipped_at' => 'nullable|date',
            'delivered_at' => 'nullable|date',
            'tracking_notes' => 'nullable|string|max:1000',
        ]);

        $order->update($request->only([
            'tracking_number',
            'carrier',
            'shipped_at',
            'delivered_at',
            'tracking_notes'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Tracking information updated successfully',
            'order' => [
                'id' => $order->id,
                'tracking_number' => $order->tracking_number,
                'carrier' => $order->carrier,
                'shipped_at' => $order->shipped_at,
                'delivered_at' => $order->delivered_at,
                'tracking_notes' => $order->tracking_notes,
            ]
        ]);
    }

    /**
     * Get all tracking entries for an order (Admin only).
     */
    public function getTrackingEntries(Order $order): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can view all tracking entries'
            ], 403);
        }

        $trackingEntries = $order->trackingEntries()
            ->ordered()
            ->get();

        return response()->json([
            'success' => true,
            'tracking_entries' => $trackingEntries->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'status' => $entry->status,
                    'description' => $entry->description,
                    'location' => $entry->location,
                    'tracked_at' => $entry->tracked_at,
                    'metadata' => $entry->metadata,
                    'created_at' => $entry->created_at,
                ];
            })
        ]);
    }

    /**
     * Render customer tracking page.
     */
    public function showPage(Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $trackingEntries = $order->trackingEntries()->ordered()->get();

        return view('orders.tracking', [
            'order' => $order,
            'trackingEntries' => $trackingEntries,
        ]);
    }

    /**
     * Render admin tracking page.
     */
    public function adminPage(Order $order)
    {
        // Only admins
        if (! Auth::user() || ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $trackingEntries = $order->trackingEntries()->ordered()->get();

        return view('admin.orders.tracking', [
            'order' => $order->load('customer'),
            'trackingEntries' => $trackingEntries,
        ]);
    }
}
