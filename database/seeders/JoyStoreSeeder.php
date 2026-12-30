<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\ProductVideo;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WholesaleInquiry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JoyStoreSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'labonifood2014@gmail.com'],
            [
                'name' => 'JOY Admin',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $settings = [
            'brand_name' => 'JOY Food & Beverage',
            'brand_short' => 'JOY',
            'manufacturer' => 'লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস',
            'tagline' => 'সস এর Boss · Fun. Tasty. Joyful!',
            'logo_url' => '/images/joy/joy-logo.jpg',
            'announcement_text' => 'স্পেশাল অফার! JOY10 কুপন কোডে ১০% ছাড় · রেস্টুরেন্ট ও পাইকারি অর্ডারে BOSSB2B কোডে ১২% ছাড়!',
            'about_title' => 'মানসম্মত স্বাদ, বাংলার প্রতিটি রান্নাঘরে।',
            'about_body' => 'জয় ফুড এন্ড বেভারেজ (প্রস্তুতকারক: লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস) বাংলাদেশের একটি নির্ভরযোগ্য খাদ্য ও পানীয় ব্র্যান্ড। বাছাইকৃত তাজা টমেটো, লাল মরিচ ও ফলের ফ্লেভার দিয়ে BSTI (BDS: 512) মান বজায় রেখে আমরা তৈরি করি হট টমেটো সস, চিলি সস, লাবনী ফ্রুটিলা এডিবল জেল ও আর্টিফিশিয়াল ফ্লেভার ড্রিংকস। খুচরা ক্রেতা থেকে শুরু করে হোটেল, রেস্টুরেন্ট ও ডিলারদের জন্য আমরা সরাসরি ডেলিভারি সুবিধা দিয়ে থাকি।',
            'bsti_note' => 'BSTI অনুমোদিত · BDS: 512 · ১০০% বাংলাদেশি পণ্য',
            'address' => 'চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ, বাংলাদেশ',
            'contact_phone' => '01700-000000',
            'contact_email' => 'joyfoodbeverage@gmail.com',
            'facebook_url' => 'https://www.facebook.com/profile.php?id=61587822448111&mibextid=ZbWKwLm',
            'youtube_url' => 'https://www.youtube.com',
            'delivery_inside' => '70',
            'delivery_outside' => '130',
            'free_delivery_min' => '1500',
            'wholesale_min_note' => 'পাইকারি ও ডিলার অর্ডারের জন্য প্রতিটি ভ্যারিয়েন্টে ন্যূনতম MOQ প্রযোজ্য।',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if (Banner::count() === 0) {
            Banner::insert([
                [
                    'badge' => 'সস এর Boss',
                    'title' => 'চিকেন রান্নার স্বাদ বাড়াতে জয় হট টমেটো সস',
                    'subtitle' => 'বাছাইকৃত সেরা টমেটো থেকে তৈরি। ঘরোয়া নাস্তা থেকে শুরু করে রেস্টুরেন্ট স্টাইল ফ্রাইড চিকেন—প্রতিটি পদেই পারফেক্ট স্বাদ।',
                    'image_url' => '/images/joy/banner-hot-sauce.jpg',
                    'cta_text' => 'প্রোডাক্ট দেখুন',
                    'cta_url' => '/products',
                    'secondary_cta_text' => 'অফার সমূহ',
                    'secondary_cta_url' => '#offers',
                    'theme' => 'dark',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'badge' => 'Fun. Tasty. Joyful!',
                    'title' => 'লাবনী ফ্রুটিলা এডিবল জেল ও ফ্লেভার ড্রিংকস',
                    'subtitle' => 'ম্যাঙ্গো ও লিচি ফ্লেভারের রিফ্রেশিং জেল কাপ ও পপসিকল ড্রিংকস জার। বাচ্চাদের টিফিন, পার্টি ও দোকানের সেরা পছন্দ।',
                    'image_url' => '/images/joy/banner-fruitila.jpg',
                    'cta_text' => 'ফ্রুটিলা সিরিজ',
                    'cta_url' => '/products?category=edible-gel',
                    'secondary_cta_text' => 'ভিডিও দেখুন',
                    'secondary_cta_url' => '#videos',
                    'theme' => 'light',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'badge' => 'B2B পাইকারি ও রেস্টুরেন্ট',
                    'title' => '৪.৫ কেজি জার ও কার্টনে সরাসরি কারখানা রেট',
                    'subtitle' => 'হোটেল, রেস্টুরেন্ট, ক্যাটারিং ও ডিস্ট্রিবিউটরদের জন্য চিলি সস ও হট টমেটো সসের বিশেষ পাইকারি মূল্য।',
                    'image_url' => '/images/joy/banner-wholesale.jpg',
                    'cta_text' => 'পাইকারি মূল্য দেখুন',
                    'cta_url' => '/wholesale',
                    'secondary_cta_text' => 'ডিলার ইনকোয়ারি',
                    'secondary_cta_url' => '/wholesale#inquiry',
                    'theme' => 'dark',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $sauces = Category::updateOrCreate(
            ['slug' => 'sauces'],
            [
                'name' => 'সস ও কেচাপ',
                'description' => 'হট টমেটো সস ও চিলি সস — খুচরা ও ৪.৫ কেজি রেস্টুরেন্ট জার।',
                'image_url' => '/images/joy/product-hot-tomato-sauce.jpg',
                'sort_order' => 1,
            ]
        );

        $gels = Category::updateOrCreate(
            ['slug' => 'edible-gel'],
            [
                'name' => 'এডিবল জেল',
                'description' => 'লাবনী ফ্রুটিলা ম্যাঙ্গো ও লিচি ফ্লেভার জেল জার।',
                'image_url' => '/images/joy/product-gel-mango.jpg',
                'sort_order' => 2,
            ]
        );

        $drinks = Category::updateOrCreate(
            ['slug' => 'drinks'],
            [
                'name' => 'ফ্লেভার ড্রিংকস',
                'description' => 'লাবনী ফ্রুটিলা আর্টিফিশিয়াল ম্যাঙ্গো ফ্লেভার ড্রিংকস ও পপ টিউব।',
                'image_url' => '/images/joy/product-drinks-popsicle.jpg',
                'sort_order' => 3,
            ]
        );

        $productsData = [
            [
                'category_id' => $sauces->id,
                'name' => 'জয় হট টমেটো সস (Hot Tomato Sauce)',
                'slug' => 'joy-hot-tomato-sauce',
                'short_description' => 'বাছাইকৃত সেরা টমেটো ও মশলা দিয়ে তৈরি ঘন ও মুখরোচক হট টমেটো সস। চিকেন ফ্রাই, বার্গার ও নুডুলসের জন্য পারফেক্ট।',
                'description' => "জয় হট টমেটো সস তৈরি হয় পরিশোধিত পানি, টমেটো পেস্ট, লাল মরিচ ও নির্বাচিত মশলার নিখুঁত মিশ্রণে। এটি ঘরোয়া রান্না ও প্রফেশনাল রেস্টুরেন্ট কিচেন—দুই জায়গাতেই সমান জনপ্রিয়।\n\nপরিবারের জন্য ৫০০ গ্রাম বোতল থেকে শুরু করে রেস্টুরেন্ট ও ক্যাটারিং-এর জন্য ৪.৫ কেজি জার ও কার্টনে পাওয়া যাচ্ছে।",
                'ingredients' => 'Treated Water, Tomato Paste, Sugar, Citric Acid (E-330), Salt, Red Chilli, Starch Powder (E-1401), Stabilizer (E-415), Acetic Acid (E-260), Onion, Garlic, Sodium Benzoate (E-211).',
                'bsti_code' => 'BDS: 512',
                'image_url' => '/images/joy/product-hot-tomato-sauce.jpg',
                'gallery' => ['/images/joy/product-hot-tomato-sauce.jpg', '/images/joy/banner-hot-sauce.jpg'],
                'is_featured' => true,
                'is_wholesale_ready' => true,
                'sort_order' => 1,
                'variants' => [
                    ['weight_label' => '500g Bottle', 'sku' => 'JOY-HTS-500G', 'retail_price' => 120, 'sale_price' => 105, 'wholesale_price' => 88, 'min_wholesale_qty' => 12, 'stock' => 240, 'is_default' => true],
                    ['weight_label' => '1 kg Pack', 'sku' => 'JOY-HTS-1KG', 'retail_price' => 210, 'sale_price' => 190, 'wholesale_price' => 155, 'min_wholesale_qty' => 10, 'stock' => 150, 'is_default' => false],
                    ['weight_label' => '4.5 kg Jar', 'sku' => 'JOY-HTS-4.5KG', 'retail_price' => 600, 'sale_price' => 560, 'wholesale_price' => 450, 'min_wholesale_qty' => 4, 'stock' => 120, 'is_default' => false],
                    ['weight_label' => 'Carton (4 × 4.5 kg)', 'sku' => 'JOY-HTS-CTN4', 'retail_price' => 2280, 'sale_price' => 2150, 'wholesale_price' => 1760, 'min_wholesale_qty' => 2, 'stock' => 40, 'is_default' => false],
                ],
            ],
            [
                'category_id' => $sauces->id,
                'name' => 'জয় চিলি সস (Chilli Sauce)',
                'slug' => 'joy-chilli-sauce',
                'short_description' => 'ঝাল-মিষ্টি পারফেক্ট স্বাদের জয় চিলি সস। ফ্রাইড চিকেন, মোমো, রোল ও চাইনিজ রান্নার স্বাদ বাড়িয়ে দেয় বহুগুণ।',
                'description' => "তাজা লাল মরিচ ও টমেটো পেস্টের ঝাঁঝালো সমন্বয়ে তৈরি জয় চিলি সস। BSTI (BDS: 512) মান নিয়ন্ত্রণের আওতায় উৎপাদিত।\n\nআপনার ব্যবসার প্রয়োজন অনুযায়ী ৫০০ গ্রাম বোতল, ৪.৫ কেজি জার বা পুরো কার্টন সিলেক্ট করে অর্ডার করতে পারবেন।",
                'ingredients' => 'Treated Water, Tomato Paste, Sugar, Citric Acid (E-330), Salt, Red Chilli, Starch Powder (E-1401), Stabilizer (E-415), Acetic Acid (E-260), Onion, Garlic, Sodium Benzoate (E-211).',
                'bsti_code' => 'BDS: 512',
                'image_url' => '/images/joy/product-chilli-sauce.jpg',
                'gallery' => ['/images/joy/product-chilli-sauce.jpg', '/images/joy/banner-wholesale.jpg'],
                'is_featured' => true,
                'is_wholesale_ready' => true,
                'sort_order' => 2,
                'variants' => [
                    ['weight_label' => '500g Bottle', 'sku' => 'JOY-CS-500G', 'retail_price' => 130, 'sale_price' => 115, 'wholesale_price' => 92, 'min_wholesale_qty' => 12, 'stock' => 200, 'is_default' => false],
                    ['weight_label' => '4.5 kg Jar', 'sku' => 'JOY-CS-4.5KG', 'retail_price' => 600, 'sale_price' => 550, 'wholesale_price' => 440, 'min_wholesale_qty' => 4, 'stock' => 160, 'is_default' => true],
                    ['weight_label' => 'Carton (4 × 4.5 kg)', 'sku' => 'JOY-CS-CTN4', 'retail_price' => 2250, 'sale_price' => 2100, 'wholesale_price' => 1720, 'min_wholesale_qty' => 2, 'stock' => 45, 'is_default' => false],
                ],
            ],
            [
                'category_id' => $gels->id,
                'name' => 'লাবনী ফ্রুটিলা এডিবল জেল — Mango',
                'slug' => 'laboni-fruitila-gel-mango',
                'short_description' => 'মিষ্টি পাকা আমের ফ্লেভারে মজাদার সফট এডিবল জেল কাপ। প্রতি জারে ৩০ গ্রাম × ৫০ পিস।',
                'description' => "Fun. Tasty. Joyful! ছোট-বড় সবার প্রিয় লাবনী ফ্রুটিলা এডিবল জেল ম্যাঙ্গো ফ্লেভার। ঠান্ডা করে পরিবেশন করলে স্বাদ আরও দারুণ লাগে। স্কুলের টিফিন, জন্মদিন ও মুদি দোকানের দ্রুত বিক্রি হওয়া পণ্য।",
                'ingredients' => 'Water, Sugar, Carrageenan/Gelatin Alternative, Citric Acid, Mango Flavor, Sodium Benzoate, Permitted Food Color.',
                'bsti_code' => 'BSTI Certified',
                'image_url' => '/images/joy/product-gel-mango.jpg',
                'gallery' => ['/images/joy/product-gel-mango.jpg', '/images/joy/banner-fruitila.jpg'],
                'is_featured' => true,
                'is_wholesale_ready' => true,
                'sort_order' => 3,
                'variants' => [
                    ['weight_label' => '30g × 50 pcs (1 Jar)', 'sku' => 'LFG-MNG-50', 'retail_price' => 200, 'sale_price' => 185, 'wholesale_price' => 145, 'min_wholesale_qty' => 6, 'stock' => 180, 'is_default' => true],
                    ['weight_label' => 'Bundle (6 Jars)', 'sku' => 'LFG-MNG-6J', 'retail_price' => 1140, 'sale_price' => 1050, 'wholesale_price' => 840, 'min_wholesale_qty' => 2, 'stock' => 60, 'is_default' => false],
                    ['weight_label' => 'Carton (12 Jars)', 'sku' => 'LFG-MNG-12J', 'retail_price' => 2200, 'sale_price' => 2040, 'wholesale_price' => 1650, 'min_wholesale_qty' => 1, 'stock' => 30, 'is_default' => false],
                ],
            ],
            [
                'category_id' => $gels->id,
                'name' => 'লাবনী ফ্রুটিলা এডিবল জেল — Lychee',
                'slug' => 'laboni-fruitila-gel-lychee',
                'short_description' => 'রিফ্রেশিং লিচি ফ্লেভারের ক্লিয়ার জেল কাপ। প্রতি জারে ৩০ গ্রাম × ৫০ পিস।',
                'description' => "তাজা লিচুর সুবাস ও নরম টেক্সচারে তৈরি লাবনী ফ্রুটিলা এডিবল জেল (লিচি/ক্লিয়ার)। গরম দিনে ঠান্ডা করে খেলে দারুণ রিফ্রেশমেন্ট দেয়। খুচরা ও পাইকারি উভয় অর্ডারের জন্য স্টকে আছে।",
                'ingredients' => 'Water, Sugar, Gel Powder, Citric Acid, Lychee Flavor, Sodium Benzoate.',
                'bsti_code' => 'BSTI Certified',
                'image_url' => '/images/joy/product-gel-lychee.jpg',
                'gallery' => ['/images/joy/product-gel-lychee.jpg', '/images/joy/banner-fruitila.jpg'],
                'is_featured' => true,
                'is_wholesale_ready' => true,
                'sort_order' => 4,
                'variants' => [
                    ['weight_label' => '30g × 50 pcs (1 Jar)', 'sku' => 'LFG-LYC-50', 'retail_price' => 200, 'sale_price' => 185, 'wholesale_price' => 145, 'min_wholesale_qty' => 6, 'stock' => 160, 'is_default' => true],
                    ['weight_label' => 'Carton (12 Jars)', 'sku' => 'LFG-LYC-12J', 'retail_price' => 2200, 'sale_price' => 2040, 'wholesale_price' => 1650, 'min_wholesale_qty' => 1, 'stock' => 28, 'is_default' => false],
                ],
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'লাবনী ফ্রুটিলা ড্রিংকস — Mango Popsicle',
                'slug' => 'laboni-fruitila-drinks-popsicle',
                'short_description' => 'আম আকৃতির দারুণ মজাদার ফ্লেভার ড্রিংকস টিউব। ফ্রিজে জমিয়ে পপসিকল হিসেবেও খাওয়া যায়। ৩৫ গ্রাম × ৪০ পিস।',
                'description' => "বাচ্চাদের কাছে দারুণ জনপ্রিয় আম আকৃতির ফ্লেভার ড্রিংকস। সাধারণভাবে ঠান্ডা পানীয় হিসেবে অথবা ডিপ ফ্রিজে জমিয়ে আইস পপসিকল হিসেবে উপভোগ করা যায়।",
                'ingredients' => 'Treated Water, Sugar, Citric Acid, Mango Artificial Flavor, Stabilizer, Sodium Benzoate, Permitted Color.',
                'bsti_code' => 'BSTI Certified',
                'image_url' => '/images/joy/product-drinks-popsicle.jpg',
                'gallery' => ['/images/joy/product-drinks-popsicle.jpg', '/images/joy/banner-fruitila.jpg'],
                'is_featured' => true,
                'is_wholesale_ready' => true,
                'sort_order' => 5,
                'variants' => [
                    ['weight_label' => '35g × 40 pcs (1 Jar)', 'sku' => 'LFD-POP-40', 'retail_price' => 200, 'sale_price' => 180, 'wholesale_price' => 140, 'min_wholesale_qty' => 6, 'stock' => 200, 'is_default' => true],
                    ['weight_label' => 'Carton (12 Jars)', 'sku' => 'LFD-POP-12J', 'retail_price' => 2160, 'sale_price' => 1980, 'wholesale_price' => 1620, 'min_wholesale_qty' => 1, 'stock' => 35, 'is_default' => false],
                ],
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'লাবনী ফ্রুটিলা ড্রিংকস — Mango Stick',
                'slug' => 'laboni-fruitila-drinks-stick',
                'short_description' => 'লম্বা স্টিক প্যাক ম্যাঙ্গো ফ্লেভার ড্রিংকস — সহজে ক্যারি ও খাওয়ার উপযোগী। ৩৫ গ্রাম × ৪০ পিস।',
                'description' => "স্কুল, খেলাধুলা কিংবা গরমের দুপুরে ঝটপট রিফ্রেশমেন্টের জন্য লাবনী ফ্রুটিলা লম্বা স্টিক ড্রিংকস। পাইকারি দোকানদার ও ইভেন্ট অর্ডারের জন্য বিশেষ ডিসকাউন্ট চালু আছে।",
                'ingredients' => 'Treated Water, Sugar, Citric Acid, Mango Artificial Flavor, Stabilizer, Sodium Benzoate, Permitted Color.',
                'bsti_code' => 'BSTI Certified',
                'image_url' => '/images/joy/product-drinks-stick.jpg',
                'gallery' => ['/images/joy/product-drinks-stick.jpg', '/images/joy/banner-fruitila.jpg'],
                'is_featured' => false,
                'is_wholesale_ready' => true,
                'sort_order' => 6,
                'variants' => [
                    ['weight_label' => '35g × 40 pcs (1 Jar)', 'sku' => 'LFD-STK-40', 'retail_price' => 200, 'sale_price' => 180, 'wholesale_price' => 140, 'min_wholesale_qty' => 6, 'stock' => 190, 'is_default' => true],
                    ['weight_label' => 'Carton (12 Jars)', 'sku' => 'LFD-STK-12J', 'retail_price' => 2160, 'sale_price' => 1980, 'wholesale_price' => 1620, 'min_wholesale_qty' => 1, 'stock' => 32, 'is_default' => false],
                ],
            ],
        ];

        $productModels = [];
        foreach ($productsData as $data) {
            $variants = $data['variants'];
            unset($data['variants']);
            $product = Product::updateOrCreate(['slug' => $data['slug']], $data);
            $productModels[$data['slug']] = $product;

            if ($product->variants()->count() === 0) {
                foreach ($variants as $variant) {
                    $product->variants()->create($variant);
                }
            }
        }

        if (ProductVideo::count() === 0) {
            ProductVideo::insert([
                [
                    'product_id' => $productModels['joy-hot-tomato-sauce']->id,
                    'title' => 'জয় হট টমেটো সস দিয়ে ক্রিস্পি চিকেন উইংস রেসিপি',
                    'channel_name' => 'Dhaka Food Vlogger (YouTube)',
                    'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                    'youtube_id' => 'dQw4w9WgXcQ',
                    'thumbnail_url' => '/images/joy/banner-hot-sauce.jpg',
                    'duration_label' => '04:15',
                    'sort_order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'product_id' => $productModels['joy-chilli-sauce']->id,
                    'title' => 'রেস্টুরেন্ট স্টাইল চিলি সস রিভিউ — ৪.৫ কেজি জার আনবক্সিং',
                    'channel_name' => 'Bangla Kitchen Review',
                    'youtube_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                    'youtube_id' => 'aqz-KE-bpKQ',
                    'thumbnail_url' => '/images/joy/banner-wholesale.jpg',
                    'duration_label' => '06:30',
                    'sort_order' => 2,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'product_id' => $productModels['laboni-fruitila-gel-mango']->id,
                    'title' => 'লাবনী ফ্রুটিলা ম্যাঙ্গো ও লিচি জেল — বাচ্চাদের টেস্ট টেস্ট!',
                    'channel_name' => 'Tasty Treats BD',
                    'youtube_url' => 'https://www.youtube.com/watch?v=YE7VzlLtp-4',
                    'youtube_id' => 'YE7VzlLtp-4',
                    'thumbnail_url' => '/images/joy/banner-fruitila.jpg',
                    'duration_label' => '03:45',
                    'sort_order' => 3,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'product_id' => $productModels['laboni-fruitila-drinks-popsicle']->id,
                    'title' => 'গরমের সেরা পপসিকল ড্রিংকস — ফ্রুটিলা ম্যাঙ্গো রিভিউ',
                    'channel_name' => 'Foodie Adda BD',
                    'youtube_url' => 'https://www.youtube.com/watch?v=ScMzIvxBSi4',
                    'youtube_id' => 'ScMzIvxBSi4',
                    'thumbnail_url' => '/images/joy/product-drinks-popsicle.jpg',
                    'duration_label' => '02:55',
                    'sort_order' => 4,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $coupons = [
            [
                'code' => 'JOY10',
                'title' => 'সকল খুচরা অর্ডারে ১০% ছাড়',
                'description' => 'ন্যূনতম ৳৩০০ টাকার খুচরা অর্ডারে JOY10 ব্যবহার করুন এবং সর্বোচ্চ ৳২০০ টাকা পর্যন্ত ছাড় পান।',
                'applies_to' => 'b2c',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'min_order_amount' => 300,
                'max_discount' => 200,
                'expires_at' => now()->addMonths(2),
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'code' => 'SAUCE50',
                'title' => '৳৫০ টাকা ফ্ল্যাট ডিসকাউন্ট',
                'description' => '৳৫০০ বা তার বেশি যেকোনো অর্ডারে সাথে সাথে ৳৫০ টাকা ছাড়।',
                'applies_to' => 'all',
                'discount_type' => 'fixed',
                'discount_value' => 50,
                'min_order_amount' => 500,
                'max_discount' => 50,
                'expires_at' => now()->addMonths(1),
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'code' => 'BOSSB2B',
                'title' => 'পাইকারি ও রেস্টুরেন্টে ১২% ছাড়',
                'description' => 'হোটেল, রেস্টুরেন্ট ও ডিলারদের ৳৩,০০০+ পাইকারি অর্ডারে বিশেষ ১২% ছাড়।',
                'applies_to' => 'b2b',
                'discount_type' => 'percent',
                'discount_value' => 12,
                'min_order_amount' => 3000,
                'max_discount' => 1500,
                'expires_at' => now()->addMonths(3),
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }

        $paymentMethods = [
            [
                'name' => 'bKash Personal',
                'code' => 'bkash_personal',
                'type' => 'personal_mfs',
                'account_number' => '01711-000001',
                'account_type' => 'Personal',
                'instructions' => 'বিকাশ অ্যাপে "Send Money" সিলেক্ট করে উপরের নম্বরে মোট টাকা পাঠান। এরপর আপনার বিকাশ নম্বর ও TrxID নিচে লিখুন।',
                'accent_color' => '#E2136E',
                'api_config' => null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Nagad Personal',
                'code' => 'nagad_personal',
                'type' => 'personal_mfs',
                'account_number' => '01711-000002',
                'account_type' => 'Personal',
                'instructions' => 'নগদ অ্যাপ থেকে "Send Money" করে টাকা পাঠান এবং প্রেরক নম্বর ও Transaction ID নিচে দিন।',
                'accent_color' => '#F15A22',
                'api_config' => null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Rocket Personal',
                'code' => 'rocket_personal',
                'type' => 'personal_mfs',
                'account_number' => '01711-0000038',
                'account_type' => 'Personal',
                'instructions' => 'রকেট অ্যাপ থেকে Send Money করে রেফারেন্সে অর্ডার নম্বর উল্লেখ করুন এবং TrxID দিন।',
                'accent_color' => '#8C3494',
                'api_config' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'bKash / SSLCommerz API Gateway',
                'code' => 'sslcommerz_api',
                'type' => 'api_gateway',
                'account_number' => null,
                'account_type' => 'Merchant API',
                'instructions' => 'অটোমেটিক পেমেন্ট গেটওয়ে (কার্ড, bKash/Nagad Merchant API)। অ্যাডমিন প্যানেল থেকে লাইভ API Key সেট করুন।',
                'accent_color' => '#1F5F8B',
                'api_config' => ['mode' => 'sandbox', 'provider' => 'SSLCommerz', 'store_id' => 'joy_sandbox', 'store_password' => ''],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Cash on Delivery (COD)',
                'code' => 'cod',
                'type' => 'cod',
                'account_number' => null,
                'account_type' => 'Pay at Doorstep',
                'instructions' => 'পণ্য হাতে পেয়ে ডেলিভারি ম্যানের কাছে নগদ টাকা পরিশোধ করুন।',
                'accent_color' => '#236B36',
                'api_config' => null,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($paymentMethods as $pm) {
            PaymentMethod::updateOrCreate(['code' => $pm['code']], $pm);
        }

        $blogs = [
            [
                'title' => 'জয় হট টমেটো ও চিলি সস দিয়ে ১৫ মিনিটে স্পাইসি গ্লেজড চিকেন ফ্রাই',
                'slug' => 'spicy-glazed-chicken-fry-recipe',
                'category' => 'রেসিপি',
                'excerpt' => 'ঘরেই তৈরি করুন রেস্টুরেন্টের মতো মচমচে ও ঝাল-মিষ্টি গ্লেজড চিকেন — জয় সস দিয়ে সহজ ৩টি ধাপে।',
                'content' => "উপকরণ:\n- মুরগির ডানা/ড্রামস্টিক ৫০০ গ্রাম\n- জয় হট টমেটো সস ৪ টেবিল চামচ\n- জয় চিলি সস ২ টেবিল চামচ\n- রসুন কুচি, কাঁচা মরিচ ও ধনেপাতা\n\nপ্রস্তুত প্রণালি:\n১. প্রথমে লবণ ও গোলমরিচ দিয়ে মুরগি ম্যারিনেট করে সোনালি করে ভেজে নিন।\n২. প্যানে সামান্য তেলে রসুন কুচি ভেজে তাতে জয় হট টমেটো সস ও জয় চিলি সস দিয়ে ১ মিনিট নেড়ে দিন।\n৩. ভাজা চিকেন দিয়ে ভালো করে গ্লেজ কোট করুন এবং উপরে কাঁচা মরিচ ও ধনেপাতা ছড়িয়ে গরম গরম পরিবেশন করুন!",
                'cover_image' => '/images/joy/blog-chicken.jpg',
                'author' => 'JOY Kitchen',
                'read_time' => '4 মিনিট পড়া',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'কেন রেস্টুরেন্ট মালিকরা ৪.৫ কেজি জয় সস জার বেছে নিচ্ছেন?',
                'slug' => 'why-restaurants-choose-joy-4-5kg-jar',
                'category' => 'ব্যবসা ও B2B',
                'excerpt' => 'স্বাদের ধারাবাহিকতা, সাশ্রয়ী কার্টন মূল্য ও BSTI (BDS: 512) মানের নিশ্চয়তা — বড় কিচেনের স্মার্ট পছন্দ।',
                'content' => "হোটেল, ফাস্টফুড শপ ও ক্যাটারিং ব্যবসার জন্য প্রতিদিনের সসের মান একই রাখা অত্যন্ত জরুরি। জয় ফুড এন্ড বেভারেজের ৪.৫ কেজি হট টমেটো ও চিলি সস জারে থাকছে:\n\n- ঘন টেক্সচার ও কম খরচে বেশি সার্ভিং\n- BSTI (BDS: 512) অনুমোদিত নিরাপদ উৎপাদন\n- সরাসরি ফ্যাক্টরি থেকে কার্টন রেট ও নিয়মিত সাপ্লাই সুবিধা\n\nআজই আমাদের পাইকারি/B2B সেকশনে গিয়ে আপনার রেস্টুরেন্টের জন্য বিশেষ কোটেশন নিন।",
                'cover_image' => '/images/joy/banner-wholesale.jpg',
                'author' => 'JOY B2B Team',
                'read_time' => '3 মিনিট পড়া',
                'is_published' => true,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'গরমের দিনে বাচ্চাদের জন্য লাবনী ফ্রুটিলা জেল ও পপসিকল আইডিয়া',
                'slug' => 'summer-treats-laboni-fruitila-gel',
                'category' => 'টিপস',
                'excerpt' => 'টিফিন বক্স, জন্মদিনের পার্টি ও গরমের বিকেলে জেল কাপ ও ম্যাঙ্গো ড্রিংকস সাজিয়ে পরিবেশন করার মজার উপায়।',
                'content' => "লাবনী ফ্রুটিলা এডিবল জেল (ম্যাঙ্গো ও লিচি) এবং ম্যাঙ্গো পপসিকল ড্রিংকস শুধু স্বাদেই নয়, পরিবেশনের দিক থেকেও বাচ্চাদের দারুণ পছন্দের।\n\nটিপস:\n- ফ্রুটিলা ম্যাঙ্গো ড্রিংকস টিউবগুলো ৩–৪ ঘণ্টা ডিপ ফ্রিজে রাখলেই তৈরি হয়ে যাবে দারুণ আইস পপসিকল!\n- ফলের সালাদের সাথে ঠান্ডা লিচি জেল কাপ মিশিয়ে পরিবেশন করলে দারুণ ডেজার্ট তৈরি হয়।",
                'cover_image' => '/images/joy/banner-fruitila.jpg',
                'author' => 'JOY Kitchen',
                'read_time' => '3 মিনিট পড়া',
                'is_published' => true,
                'published_at' => now()->subDays(12),
            ],
        ];

        foreach ($blogs as $blog) {
            BlogPost::updateOrCreate(['slug' => $blog['slug']], $blog);
        }

        if (Order::count() === 0) {
            $order1 = Order::create([
                'order_number' => 'JOY-2026-1001',
                'order_type' => 'b2c',
                'customer_name' => 'তানজিনা আক্তার',
                'phone' => '01811-223344',
                'email' => 'tanjina@example.com',
                'address' => 'বাড়ি ১২, রোড ৪, ধানমন্ডি, ঢাকা',
                'delivery_zone' => 'inside',
                'delivery_charge' => 70,
                'subtotal' => 475,
                'discount_amount' => 47.50,
                'coupon_code' => 'JOY10',
                'total' => 497.50,
                'payment_method_code' => 'bkash_personal',
                'payment_method_name' => 'bKash Personal',
                'payment_type' => 'personal_mfs',
                'sender_number' => '01811-223344',
                'trx_id' => 'BK9A28X7Q1',
                'payment_status' => 'awaiting_verification',
                'order_status' => 'pending',
                'notes' => 'বিকেল ৫টার পর ডেলিভারি হলে ভালো হয়।',
            ]);

            $order1->items()->create([
                'product_id' => $productModels['joy-hot-tomato-sauce']->id,
                'product_name' => 'জয় হট টমেটো সস (Hot Tomato Sauce)',
                'weight_label' => '500g Bottle',
                'unit_price' => 105,
                'quantity' => 1,
                'line_total' => 105,
            ]);
            $order1->items()->create([
                'product_id' => $productModels['laboni-fruitila-gel-mango']->id,
                'product_name' => 'লাবনী ফ্রুটিলা এডিবল জেল — Mango',
                'weight_label' => '30g × 50 pcs (1 Jar)',
                'unit_price' => 185,
                'quantity' => 2,
                'line_total' => 370,
            ]);

            $order2 = Order::create([
                'order_number' => 'JOY-2026-1002',
                'order_type' => 'b2b',
                'customer_name' => 'কামরুল হাসান',
                'company_name' => 'স্পাইস হাউস রেস্টুরেন্ট',
                'phone' => '01722-556677',
                'email' => 'spicehouse@example.com',
                'address' => 'চাষাঢ়া মেইন রোড, নারায়ণগঞ্জ',
                'delivery_zone' => 'inside',
                'delivery_charge' => 0,
                'subtotal' => 3480,
                'discount_amount' => 417.60,
                'coupon_code' => 'BOSSB2B',
                'total' => 3062.40,
                'payment_method_code' => 'nagad_personal',
                'payment_method_name' => 'Nagad Personal',
                'payment_type' => 'personal_mfs',
                'sender_number' => '01722-556677',
                'trx_id' => 'NG4K88Z1M2',
                'payment_status' => 'paid',
                'order_status' => 'confirmed',
                'notes' => 'নিয়মিত সাপ্তাহিক অর্ডার।',
            ]);

            $order2->items()->create([
                'product_id' => $productModels['joy-chilli-sauce']->id,
                'product_name' => 'জয় চিলি সস (Chilli Sauce)',
                'weight_label' => 'Carton (4 × 4.5 kg)',
                'unit_price' => 1720,
                'quantity' => 1,
                'line_total' => 1720,
            ]);
            $order2->items()->create([
                'product_id' => $productModels['joy-hot-tomato-sauce']->id,
                'product_name' => 'জয় হট টমেটো সস (Hot Tomato Sauce)',
                'weight_label' => 'Carton (4 × 4.5 kg)',
                'unit_price' => 1760,
                'quantity' => 1,
                'line_total' => 1760,
            ]);
        }

        if (WholesaleInquiry::count() === 0) {
            WholesaleInquiry::create([
                'business_name' => 'ক্রিস্পি বাইট ফাস্টফুড',
                'contact_name' => 'মেহেদী হাসান',
                'phone' => '01911-334455',
                'email' => 'crispybite@example.com',
                'location' => 'মিরপুর ১০, ঢাকা',
                'estimated_monthly_qty' => '২০–৩০ কার্টন (৪.৫ কেজি জার)',
                'products_interest' => 'জয় হট টমেটো সস ও চিলি সস',
                'message' => 'আমাদের ৩টি ব্রাঞ্চের জন্য মাসিক সাপ্লাই চুক্তি ও ডিলার রেট জানতে চাই।',
                'is_reviewed' => false,
            ]);
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'name' => 'রাশেদ করিম',
                'email' => 'rashed@example.com',
                'subject' => 'ডিস্ট্রিবিউটর হওয়ার নিয়ম',
                'message' => 'সিলেট জেলার জন্য জয় ফুড ও লাবনী ফ্রুটিলার ডিলারশিপ নিতে চাই। যোগাযোগের সময় জানালে ভালো হয়।',
                'is_read' => false,
            ]);
        }
    }
}
