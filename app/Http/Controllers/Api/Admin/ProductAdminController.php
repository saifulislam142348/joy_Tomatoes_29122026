<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductAdminController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Product::query()->with(['category', 'variants'])->orderBy('sort_order')->get(),
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['name']);
        $variants = $validated['variants'];
        unset($validated['variants']);

        $product = DB::transaction(function () use ($validated, $variants) {
            $product = Product::create($validated);
            foreach ($variants as $v) {
                $product->variants()->create($v);
            }
            return $product->load(['category', 'variants']);
        });

        return response()->json(['message' => 'প্রোডাক্ট যোগ করা হয়েছে।', 'data' => $product], 201);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $this->validatePayload($request, $product->id);
        if (! empty($validated['slug'])) {
            $validated['slug'] = $this->uniqueSlug($validated['slug'], $product->id);
        }
        $variants = $validated['variants'];
        unset($validated['variants']);

        DB::transaction(function () use ($product, $validated, $variants) {
            $product->update($validated);
            $keepIds = [];

            foreach ($variants as $v) {
                if (! empty($v['id'])) {
                    $existing = $product->variants()->whereKey($v['id'])->first();
                    if ($existing) {
                        $existing->update($v);
                        $keepIds[] = $existing->id;
                        continue;
                    }
                }
                unset($v['id']);
                $created = $product->variants()->create($v);
                $keepIds[] = $created->id;
            }

            $product->variants()->whereNotIn('id', $keepIds)->delete();
        });

        return response()->json([
            'message' => 'প্রোডাক্ট আপডেট হয়েছে।',
            'data' => $product->fresh(['category', 'variants']),
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json(['message' => 'প্রোডাক্ট ডিলিট হয়েছে।']);
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $request->file('image')->store('products', 'public');

        return response()->json([
            'url' => '/storage/'.$path,
        ]);
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('products', 'slug')->ignore($ignoreId)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'ingredients' => ['nullable', 'string'],
            'bsti_code' => ['nullable', 'string', 'max:60'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['boolean'],
            'is_wholesale_ready' => ['boolean'],
            'status' => ['required', Rule::in(['active', 'draft'])],
            'sort_order' => ['integer', 'min:0'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer'],
            'variants.*.weight_label' => ['required', 'string', 'max:120'],
            'variants.*.sku' => ['nullable', 'string', 'max:80'],
            'variants.*.retail_price' => ['required', 'numeric', 'min:0'],
            'variants.*.sale_price' => ['nullable', 'numeric', 'min:0'],
            'variants.*.wholesale_price' => ['required', 'numeric', 'min:0'],
            'variants.*.min_wholesale_qty' => ['required', 'integer', 'min:1'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.is_default' => ['boolean'],
        ]);
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'product';
        $slug = $base;
        $i = 2;
        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
