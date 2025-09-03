<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductReturn;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductReturnController extends Controller
{
    /**
     * Display a listing of the user's returns.
     */
    public function index()
    {
        $user = Auth::user();
        $returns = $user->returns()
            ->with(['order'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('returns.index', compact('returns'));
    }

    /**
     * Show the form for creating a new return.
     */
    public function create(Order $order)
    {
        // Check if user owns this order
        if ($order->customer_id !== Auth::id()) {
            abort(403, 'You can only create returns for your own orders');
        }

        // Check if order can be returned
        if (!$order->canBeReturned()) {
            abort(400, 'This order cannot be returned');
        }

        return view('returns.create', compact('order'));
    }

    /**
     * Store a newly created return.
     */
    public function store(Request $request, Order $order): JsonResponse
    {
        // Check if user owns this order
        if ($order->customer_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only create returns for your own orders'
            ], 403);
        }

        // Check if order can be returned
        if (!$order->canBeReturned()) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be returned'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:return,refund,exchange',
            'reason' => 'required|string|max:1000',
            'description' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $return = ProductReturn::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'return_number' => ProductReturn::generateReturnNumber(),
            'type' => $request->type,
            'reason' => $request->reason,
            'description' => $request->description,
            'requested_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request submitted successfully',
            'return' => $return->load('order')
        ], 201);
    }

    /**
     * Display the specified return.
     */
    public function show(ProductReturn $return): JsonResponse
    {
        // Check if user owns this return
        if ($return->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only view your own returns'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'return' => [
                'id' => $return->id,
                'return_number' => $return->return_number,
                'type' => $return->type,
                'type_info' => $return->getTypeInfo(),
                'status' => $return->status,
                'status_info' => $return->getStatusInfo(),
                'reason' => $return->reason,
                'description' => $return->description,
                'refund_amount' => $return->refund_amount,
                'refund_method' => $return->refund_method,
                'refund_reference' => $return->refund_reference,
                'admin_notes' => $return->admin_notes,
                'requested_at' => $return->requested_at,
                'approved_at' => $return->approved_at,
                'processed_at' => $return->processed_at,
                'completed_at' => $return->completed_at,
                'can_be_cancelled' => $return->canBeCancelled(),
                'order' => $return->order,
            ]
        ]);
    }

    /**
     * Cancel a return request.
     */
    public function cancel(ProductReturn $return): JsonResponse
    {
        // Check if user owns this return
        if ($return->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only cancel your own returns'
            ], 403);
        }

        if (!$return->canBeCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'This return cannot be cancelled'
            ], 400);
        }

        $return->update([
            'status' => 'cancelled',
            'completed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request cancelled successfully'
        ]);
    }

    /**
     * Approve a return request (Admin only).
     */
    public function approve(Request $request, ProductReturn $return): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can approve returns'
            ], 403);
        }

        if ($return->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending returns can be approved'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'refund_amount' => 'nullable|numeric|min:0',
            'refund_method' => 'nullable|in:original_payment,store_credit,bank_transfer',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $return->update([
            'status' => 'approved',
            'approved_at' => now(),
            'refund_amount' => $request->refund_amount ?? $return->order->total_amount,
            'refund_method' => $request->refund_method ?? 'original_payment',
            'admin_notes' => $request->admin_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request approved successfully',
            'return' => $return
        ]);
    }

    /**
     * Reject a return request (Admin only).
     */
    public function reject(Request $request, ProductReturn $return): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can reject returns'
            ], 403);
        }

        if ($return->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending returns can be rejected'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'admin_notes' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $return->update([
            'status' => 'rejected',
            'completed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request rejected',
            'return' => $return
        ]);
    }

    /**
     * Complete a return request (Admin only).
     */
    public function complete(Request $request, ProductReturn $return): JsonResponse
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only administrators can complete returns'
            ], 403);
        }

        if ($return->status !== 'processing') {
            return response()->json([
                'success' => false,
                'message' => 'Only processing returns can be completed'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'refund_reference' => 'nullable|string|max:255',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $return->update([
            'status' => 'completed',
            'completed_at' => now(),
            'refund_reference' => $request->refund_reference,
            'admin_notes' => $request->admin_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request completed successfully',
            'return' => $return
        ]);
    }
}
