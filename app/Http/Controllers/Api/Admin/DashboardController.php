<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $mysqlVersion = null;
        try {
            $row = DB::selectOne('SELECT VERSION() AS version');
            $mysqlVersion = $row?->version;
        } catch (\Throwable) {
            $mysqlVersion = null;
        }

        return response()->json([
            'stats' => [
                'total_projects' => Project::count(),
                'published_projects' => Project::where('status', 'published')->count(),
                'featured_projects' => Project::where('featured', true)->count(),
                'total_skills' => Skill::count(),
                'total_messages' => ContactMessage::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recent_projects' => Project::query()
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get(['id', 'title', 'slug', 'category', 'status', 'featured', 'year', 'image_url', 'updated_at']),
            'recent_messages' => ContactMessage::query()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['id', 'name', 'email', 'subject', 'message', 'is_read', 'created_at']),
            'environment' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'database_driver' => config('database.default'),
                'database_name' => config('database.connections.' . config('database.default') . '.database'),
                'mysql_version' => $mysqlVersion,
            ],
        ]);
    }
}
