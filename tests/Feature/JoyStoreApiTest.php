<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVideo;
use App\Models\User;
use Database\Seeders\JoyStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class JoyStoreApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_bootstrap_returns_banners_products_videos_coupons_and_dual_payments(): void
    {
        $this->seed(JoyStoreSeeder::class);

        $response = $this->getJson('/api/store/bootstrap')->assertOk();
        $response->assertJsonCount(3, 'banners');
        $response->assertJsonCount(6, 'products');
        $response->assertJsonCount(4, 'videos');
        $response->assertJsonCount(3, 'coupons');
        $response->assertJsonCount(5, 'payment_methods');

        // Make sure api_config secrets are never exposed on public endpoint
        $this->assertArrayNotHasKey('api_config', $response->json('payment_methods.3'));
    }

    public function test_coupon_validation_distinguishes_b2c_and_b2b(): void
    {
        $this->seed(JoyStoreSeeder::class);

        $this->postJson('/api/store/coupons/validate', [
            'code' => 'JOY10',
            'subtotal' => 500,
            'order_type' => 'b2c',
        ])->assertOk()->assertJsonPath('discount_amount', 50);

        $this->postJson('/api/store/coupons/validate', [
            'code' => 'BOSSB2B',
            'subtotal' => 4000,
            'order_type' => 'b2c',
        ])->assertStatus(422);

        $this->postJson('/api/store/coupons/validate', [
            'code' => 'BOSSB2B',
            'subtotal' => 4000,
            'order_type' => 'b2b',
        ])->assertOk()->assertJsonPath('discount_amount', 480);
    }

    public function test_personal_mfs_checkout_requires_sender_number_and_trx_id(): void
    {
        $this->seed(JoyStoreSeeder::class);
        $variant = Product::first()->variants()->first();

        $this->postJson('/api/store/orders', [
            'order_type' => 'b2c',
            'customer_name' => 'Rahim',
            'phone' => '01711000000',
            'address' => 'Dhaka',
            'delivery_zone' => 'inside',
            'payment_method_code' => 'bkash_personal',
            'items' => [['variant_id' => $variant->id, 'quantity' => 1]],
        ])->assertStatus(422);

        $this->postJson('/api/store/orders', [
            'order_type' => 'b2c',
            'customer_name' => 'Rahim',
            'phone' => '01711000000',
            'address' => 'Dhaka',
            'delivery_zone' => 'inside',
            'payment_method_code' => 'bkash_personal',
            'sender_number' => '01711000000',
            'trx_id' => 'BKTEST123',
            'coupon_code' => 'SAUCE50',
            'items' => [['variant_id' => $variant->id, 'quantity' => 6]],
        ])->assertCreated()
            ->assertJsonPath('order.payment_status', 'awaiting_verification')
            ->assertJsonPath('order.coupon_code', 'SAUCE50');
    }

    public function test_youtube_id_extractor_parses_standard_and_short_urls(): void
    {
        $this->assertSame('dQw4w9WgXcQ', ProductVideo::extractYoutubeId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('aqz-KE-bpKQ', ProductVideo::extractYoutubeId('https://youtu.be/aqz-KE-bpKQ'));
        $this->assertSame('YE7VzlLtp-4', ProductVideo::extractYoutubeId('https://www.youtube.com/shorts/YE7VzlLtp-4'));
    }

    public function test_admin_can_manage_personal_mfs_and_orders(): void
    {
        $this->seed(JoyStoreSeeder::class);
        $admin = User::where('email', 'labonifood2014@gmail.com')->first();
        Sanctum::actingAs($admin);

        $this->postJson('/api/admin/payment-methods', [
            'name' => 'Upay Personal',
            'type' => 'personal_mfs',
            'account_number' => '01911-998877',
            'account_type' => 'Personal',
            'instructions' => 'Send Money to Upay number.',
            'is_active' => true,
        ])->assertCreated()->assertJsonPath('data.name', 'Upay Personal');

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('stats.total_products', 6)
            ->assertJsonPath('stats.active_banners', 3);
    }
}
