<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVideo;
use App\Models\SiteSetting;
use App\Models\WholesaleInquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreController extends Controller
{
    public function bootstrap(): JsonResponse
    {
        return response()->json([
            'settings' => SiteSetting::getMap(),
            'banners' => Banner::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'products' => Product::query()
                ->where('status', 'active')
                ->with(['category:id,name,slug', 'variants'])
                ->orderBy('sort_order')
                ->get(),
            'videos' => ProductVideo::query()
                ->where('is_active', true)
                ->with('product:id,name,slug')
                ->orderBy('sort_order')
                ->get(),
            'coupons' => Coupon::query()
                ->where('is_active', true)
                ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                ->orderByDesc('is_featured')
                ->get(),
            'blogs' => BlogPost::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->limit(6)
                ->get(),
            'payment_methods' => PaymentMethod::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'code', 'type', 'account_number', 'account_type', 'instructions', 'accent_color']),
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $query = Product::query()
            ->where('status', 'active')
            ->with(['category:id,name,slug', 'variants'])
            ->orderBy('sort_order');

        if ($slug = $request->string('category')->trim()->toString()) {
            if ($slug !== 'all') {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            }
        }

        if ($request->boolean('wholesale')) {
            $query->where('is_wholesale_ready', true);
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        return response()->json(['data' => $query->get()]);
    }

    public function showProduct(string $slug): JsonResponse
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', 'active')
            ->with(['category:id,name,slug', 'variants', 'videos'])
            ->firstOrFail();

        $related = Product::query()
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->with(['category:id,name,slug', 'variants'])
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return response()->json([
            'data' => $product,
            'related' => $related,
        ]);
    }

    public function blogs(): JsonResponse
    {
        $posts = BlogPost::query()
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->get();

        return response()->json(['data' => $posts]);
    }

    public function showBlog(string $slug): JsonResponse
    {
        $post = BlogPost::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return response()->json(['data' => $post]);
    }

    public function validateCoupon(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'order_type' => ['required', Rule::in(['b2c', 'b2b'])],
        ]);

        $coupon = Coupon::query()->where('code', strtoupper(trim($data['code'])))->first();

        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'কুপন কোডটি সঠিক নয়।',
            ], 422);
        }

        $result = $coupon->calculateDiscount((float) $data['subtotal'], $data['order_type']);

        if (! $result['valid']) {
            return response()->json($result, 422);
        }

        return response()->json([
            'valid' => true,
            'message' => $result['message'],
            'coupon' => $coupon,
            'discount_amount' => $result['amount'],
        ]);
    }

    public function placeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_type' => ['required', Rule::in(['b2c', 'b2b'])],
            'customer_name' => ['required', 'string', 'max:140'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['required', 'string', 'max:500'],
            'delivery_zone' => ['required', Rule::in(['inside', 'outside'])],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'payment_method_code' => ['required', 'string', 'max:60'],
            'sender_number' => ['nullable', 'string', 'max:40'],
            'trx_id' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:5000'],
        ]);

        $paymentMethod = PaymentMethod::query()
            ->where('code', $validated['payment_method_code'])
            ->where('is_active', true)
            ->first();

        if (! $paymentMethod) {
            return response()->json(['message' => 'নির্বাচিত পেমেন্ট মেথডটি পাওয়া যায়নি।'], 422);
        }

        if ($paymentMethod->type === 'personal_mfs' && (empty($validated['sender_number']) || empty($validated['trx_id']))) {
            return response()->json([
                'message' => 'পার্সোনাল বিকাশ/নগদ/রকেট পেমেন্টের জন্য প্রেরক নম্বর এবং TrxID প্রদান করুন।',
                'errors' => [
                    'sender_number' => empty($validated['sender_number']) ? ['প্রেরক নম্বর প্রয়োজন।'] : [],
                    'trx_id' => empty($validated['trx_id']) ? ['Transaction ID (TrxID) প্রয়োজন।'] : [],
                ],
            ], 422);
        }

        $settings = SiteSetting::getMap();
        $deliveryCharge = $validated['delivery_zone'] === 'inside'
            ? (float) ($settings['delivery_inside'] ?? 70)
            : (float) ($settings['delivery_outside'] ?? 130);
        $freeMin = (float) ($settings['free_delivery_min'] ?? 1500);

        $order = DB::transaction(function () use ($validated, $paymentMethod, $deliveryCharge, $freeMin) {
            $subtotal = 0;
            $lines = [];

            foreach ($validated['items'] as $item) {
                $variant = ProductVariant::with('product')->findOrFail($item['variant_id']);
                $qty = (int) $item['quantity'];

                if ($validated['order_type'] === 'b2b' && $qty < $variant->min_wholesale_qty) {
                    $qty = $variant->min_wholesale_qty;
                }

                $unitPrice = $validated['order_type'] === 'b2b'
                    ? (float) $variant->wholesale_price
                    : (float) ($variant->sale_price ?: $variant->retail_price);

                $lineTotal = round($unitPrice * $qty, 2);
                $subtotal += $lineTotal;

                $lines[] = [
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product?->name ?? 'JOY Product',
                    'weight_label' => $variant->weight_label,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $discountAmount = 0;
            $appliedCode = null;
            if (! empty($validated['coupon_code'])) {
                $coupon = Coupon::query()->where('code', strtoupper(trim($validated['coupon_code'])))->first();
                if ($coupon) {
                    $calc = $coupon->calculateDiscount($subtotal, $validated['order_type']);
                    if ($calc['valid']) {
                        $discountAmount = $calc['amount'];
                        $appliedCode = $coupon->code;
                    }
                }
            }

            $finalDelivery = ($subtotal >= $freeMin && $freeMin > 0) ? 0 : $deliveryCharge;
            $total = round(max(0, $subtotal - $discountAmount + $finalDelivery), 2);

            $paymentStatus = match ($paymentMethod->type) {
                'personal_mfs' => 'awaiting_verification',
                'api_gateway' => 'pending',
                default => 'pending',
            };

            $order = Order::create([
                'order_number' => 'JOY-'.now()->format('Y').'-'.strtoupper(Str::random(5)),
                'order_type' => $validated['order_type'],
                'customer_name' => $validated['customer_name'],
                'company_name' => $validated['company_name'] ?? null,
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'delivery_zone' => $validated['delivery_zone'],
                'delivery_charge' => $finalDelivery,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'coupon_code' => $appliedCode,
                'total' => $total,
                'payment_method_code' => $paymentMethod->code,
                'payment_method_name' => $paymentMethod->name,
                'payment_type' => $paymentMethod->type,
                'sender_number' => $validated['sender_number'] ?? null,
                'trx_id' => $validated['trx_id'] ?? null,
                'payment_status' => $paymentStatus,
                'order_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }

            return $order->load('items');
        });

        return response()->json([
            'message' => 'আপনার অর্ডারটি সফলভাবে গ্রহণ করা হয়েছে!',
            'order' => $order,
            'gateway_sandbox' => $paymentMethod->type === 'api_gateway',
        ], 201);
    }

    public function submitWholesaleInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:160'],
            'contact_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'location' => ['nullable', 'string', 'max:160'],
            'estimated_monthly_qty' => ['nullable', 'string', 'max:120'],
            'products_interest' => ['nullable', 'string', 'max:250'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry = WholesaleInquiry::create($validated);

        return response()->json([
            'message' => 'আপনার পাইকারি / ডিলার আবেদন জমা হয়েছে! আমাদের টিম শীঘ্রই যোগাযোগ করবে।',
            'data' => $inquiry,
        ], 201);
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
            'message' => 'আপনার বার্তা পৌঁছেছে। আমরা দ্রুত যোগাযোগ করব।',
            'data' => $message,
        ], 201);
    }
}
