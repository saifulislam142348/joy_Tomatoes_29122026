<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => BlogPost::query()->orderByDesc('created_at')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:220', 'unique:blog_posts,slug'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:100'],
            'read_time' => ['nullable', 'string', 'max:30'],
            'is_published' => ['boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['title']) ?: 'post-'.time();
        $validated['published_at'] = ($validated['is_published'] ?? true) ? now() : null;

        return response()->json(['message' => 'ব্লগ পোস্ট প্রকাশ হয়েছে।', 'data' => BlogPost::create($validated)], 201);
    }

    public function update(Request $request, BlogPost $blog): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('blog_posts', 'slug')->ignore($blog->id)],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:100'],
            'read_time' => ['nullable', 'string', 'max:30'],
            'is_published' => ['boolean'],
        ]);

        if (! empty($validated['is_published']) && ! $blog->published_at) {
            $validated['published_at'] = now();
        }
        $blog->update($validated);

        return response()->json(['message' => 'ব্লগ আপডেট হয়েছে।', 'data' => $blog->fresh()]);
    }

    public function destroy(BlogPost $blog): JsonResponse
    {
        $blog->delete();

        return response()->json(['message' => 'ব্লগ ডিলিট হয়েছে।']);
    }
}
