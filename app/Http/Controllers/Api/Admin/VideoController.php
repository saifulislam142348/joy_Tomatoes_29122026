<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVideo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => ProductVideo::query()->with('product:id,name')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'title' => ['required', 'string', 'max:200'],
            'channel_name' => ['nullable', 'string', 'max:120'],
            'youtube_url' => ['required', 'string', 'max:500'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'duration_label' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $youtubeId = ProductVideo::extractYoutubeId($validated['youtube_url']);
        $validated['youtube_id'] = $youtubeId;
        if (empty($validated['thumbnail_url']) && $youtubeId) {
            $validated['thumbnail_url'] = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
        }

        return response()->json(['message' => 'ভিডিও যোগ হয়েছে।', 'data' => ProductVideo::create($validated)], 201);
    }

    public function update(Request $request, ProductVideo $video): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'title' => ['required', 'string', 'max:200'],
            'channel_name' => ['nullable', 'string', 'max:120'],
            'youtube_url' => ['required', 'string', 'max:500'],
            'thumbnail_url' => ['nullable', 'string', 'max:500'],
            'duration_label' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $youtubeId = ProductVideo::extractYoutubeId($validated['youtube_url']);
        $validated['youtube_id'] = $youtubeId;
        if (empty($validated['thumbnail_url']) && $youtubeId) {
            $validated['thumbnail_url'] = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
        }

        $video->update($validated);

        return response()->json(['message' => 'ভিডিও আপডেট হয়েছে।', 'data' => $video->fresh()]);
    }

    public function destroy(ProductVideo $video): JsonResponse
    {
        $video->delete();

        return response()->json(['message' => 'ভিডিও ডিলিট হয়েছে।']);
    }
}
