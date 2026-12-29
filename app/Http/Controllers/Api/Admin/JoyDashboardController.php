<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVideo;
use App\Models\WholesaleInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class JoyDashboardController extends Controller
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
                'total_orders' => Order::count(),
                'b2b_orders' => Order::where('order_type', 'b2b')->count(),
                'total_sales' => round((float) Order::where('order_status', '!=', 'cancelled')->sum('total'), 2),
                'pending_verifications' => Order::where('payment_status', 'awaiting_verification')->count(),
                'total_products' => Product::count(),
                'active_banners' => Banner::where('is_active', true)->count(),
                'active_videos' => ProductVideo::where('is_active', true)->count(),
                'active_coupons' => Coupon::where('is_active', true)->count(),
                'published_blogs' => BlogPost::where('is_published', true)->count(),
                'pending_wholesale' => WholesaleInquiry::where('is_reviewed', false)->count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recent_orders' => Order::query()->with('items')->orderByDesc('created_at')->limit(6)->get(),
            'recent_inquiries' => WholesaleInquiry::query()->orderByDesc('created_at')->limit(5)->get(),
            'environment' => [
                'php' => PHP_VERSION,
                'laravel' => app()->version(),
                'database_driver' => config('database.default'),
                'database_name' => config('database.connections.'.config('database.default').'.database'),
                'mysql_version' => $mysqlVersion,
            ],
        ]);
    }
}
