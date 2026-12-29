<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = SiteSetting::getMap();
        $projects = Project::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $skills = Skill::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $categories = $projects->pluck('category')->unique()->values();

        return response()->json([
            'settings' => $settings,
            'projects' => $projects,
            'skills' => $skills,
            'categories' => $categories,
        ]);
    }

    public function projects(Request $request): JsonResponse
    {
        $query = Project::query()
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if ($category = $request->string('category')->trim()->toString()) {
            if (strtolower($category) !== 'all') {
                $query->where('category', $category);
            }
        }

        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function showProject(string $slug): JsonResponse
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $related = Project::query()
            ->where('status', 'published')
            ->where('id', '!=', $project->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$project->category])
            ->orderBy('sort_order')
            ->limit(2)
            ->get();

        return response()->json([
            'data' => $project,
            'related' => $related,
        ]);
    }

    public function submitContact(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ]);

        $message = ContactMessage::create($validated);

        return response()->json([
            'message' => 'Thank you! Your message has been received.',
            'data' => $message,
        ], 201);
    }
}
