<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::query()->with('items')->orderByDesc('created_at');

        if ($type = $request->string('type')->trim()->toString()) {
            if (in_array($type, ['b2c', 'b2b'], true)) {
                $query->where('order_type', $type);
            }
        }

        return response()->json(['data' => $query->get()]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'payment_status' => ['sometimes', Rule::in(['pending', 'awaiting_verification', 'paid', 'failed'])],
            'order_status' => ['sometimes', Rule::in(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'অর্ডার স্ট্যাটাস আপডেট হয়েছে।',
            'data' => $order->fresh('items'),
        ]);
    }
}
