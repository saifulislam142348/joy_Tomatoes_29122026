<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => SiteSetting::getMap(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $allowedKeys = [
            'brand_name',
            'brand_short',
            'manufacturer',
            'tagline',
            'logo_url',
            'announcement_text',
            'about_title',
            'about_body',
            'bsti_note',
            'address',
            'contact_phone',
            'contact_email',
            'facebook_url',
            'youtube_url',
            'delivery_inside',
            'delivery_outside',
            'free_delivery_min',
            'wholesale_min_note',
        ];

        $validated = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            if (! in_array($key, $allowedKeys, true)) {
                continue;
            }
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_null($value) ? '' : (string) $value]
            );
        }

        return response()->json([
            'message' => 'সেটিংস সফলভাবে সংরক্ষণ হয়েছে।',
            'data' => SiteSetting::getMap(),
        ]);
    }
}
