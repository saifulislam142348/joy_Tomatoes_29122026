<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\WholesaleInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WholesaleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => WholesaleInquiry::query()->orderByDesc('created_at')->get()]);
    }

    public function update(Request $request, WholesaleInquiry $wholesale): JsonResponse
    {
        $validated = $request->validate(['is_reviewed' => ['required', 'boolean']]);
        $wholesale->update($validated);

        return response()->json(['message' => 'স্ট্যাটাস আপডেট হয়েছে।', 'data' => $wholesale->fresh()]);
    }

    public function destroy(WholesaleInquiry $wholesale): JsonResponse
    {
        $wholesale->delete();

        return response()->json(['message' => 'আবেদন ডিলিট হয়েছে।']);
    }
}
