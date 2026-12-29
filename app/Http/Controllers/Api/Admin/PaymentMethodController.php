<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => PaymentMethod::query()->orderBy('sort_order')->get()->map(function ($pm) {
                $arr = $pm->toArray();
                $arr['api_config'] = $pm->api_config; // expose to admin only
                return $arr;
            }),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => ['nullable', 'string', 'max:60', 'unique:payment_methods,code'],
            'type' => ['required', Rule::in(['personal_mfs', 'api_gateway', 'cod'])],
            'account_number' => ['nullable', 'string', 'max:60'],
            'account_type' => ['nullable', 'string', 'max:40'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'api_config' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $validated['code'] = ! empty($validated['code'])
            ? $validated['code']
            : Str::slug($validated['name'], '_').'_'.Str::lower(Str::random(3));
        $pm = PaymentMethod::create($validated);
        $arr = $pm->toArray();
        $arr['api_config'] = $pm->api_config;

        return response()->json(['message' => 'পেমেন্ট মেথড যোগ করা হয়েছে।', 'data' => $arr], 201);
    }

    public function update(Request $request, PaymentMethod $paymentMethod): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', Rule::in(['personal_mfs', 'api_gateway', 'cod'])],
            'account_number' => ['nullable', 'string', 'max:60'],
            'account_type' => ['nullable', 'string', 'max:40'],
            'instructions' => ['nullable', 'string', 'max:1000'],
            'accent_color' => ['nullable', 'string', 'max:20'],
            'api_config' => ['nullable', 'array'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);

        $paymentMethod->update($validated);
        $fresh = $paymentMethod->fresh();
        $arr = $fresh->toArray();
        $arr['api_config'] = $fresh->api_config;

        return response()->json(['message' => 'পেমেন্ট মেথড আপডেট হয়েছে।', 'data' => $arr]);
    }

    public function destroy(PaymentMethod $paymentMethod): JsonResponse
    {
        $paymentMethod->delete();

        return response()->json(['message' => 'পেমেন্ট মেথড ডিলিট হয়েছে।']);
    }
}
