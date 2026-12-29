<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import {
    ChevronLeft,
    ChevronRight,
    ShieldCheck,
    Truck,
    CreditCard,
    Building2,
    Play,
    Tag,
    ArrowRight,
    Copy,
} from 'lucide-vue-next';
import { useStore } from '@/stores/store';
import { useCart } from '@/stores/cart';
import { useToast } from '@/stores/toast';
import ProductCard from '@/components/ProductCard.vue';

const store = useStore();
const cart = useCart();
const toast = useToast();

const activeSlide = ref(0);
const activeCategory = ref('all');
let sliderTimer = null;

const banners = computed(() => store.state.banners || []);
const filteredProducts = computed(() => {
    const list = store.state.products || [];
    if (activeCategory.value === 'all') return list;
    return list.filter((p) => p.category?.slug === activeCategory.value);
});

const featuredCoupon = computed(() => store.state.coupons?.[0] || null);

function nextSlide() {
    if (!banners.value.length) return;
    activeSlide.value = (activeSlide.value + 1) % banners.value.length;
}
function prevSlide() {
    if (!banners.value.length) return;
    activeSlide.value = (activeSlide.value - 1 + banners.value.length) % banners.value.length;
}

async function copyCoupon(code) {
    try {
        await navigator.clipboard.writeText(code);
    } catch {
        // fallback toast
    }
    toast.success(`কুপন কোড ${code} কপি হয়েছে!`);
}

onMounted(() => {
    sliderTimer = setInterval(nextSlide, 5500);
});
onUnmounted(() => {
    if (sliderTimer) clearInterval(sliderTimer);
});
</script>

<template>
    <div>
        <!-- 3 Animated Hero Banners Slider -->
        <section class="hero-slider" aria-label="Featured Promotions">
            <div
                v-for="(banner, index) in banners"
                :key="banner.id"
                class="hero-slide"
                :class="[banner.theme || 'dark', { active: index === activeSlide }]"
            >
                <img :src="banner.image_url" :alt="banner.title" class="hero-slide-bg" />
                <div :class="banner.theme === 'light' ? 'hero-slide-overlay-light' : 'hero-slide-overlay-dark'"></div>
                <div class="container">
                    <div class="hero-slide-content">
                        <span v-if="banner.badge" class="hero-badge">{{ banner.badge }}</span>
                        <h1 class="hero-slide-title">{{ banner.title }}</h1>
                        <p class="hero-slide-sub">{{ banner.subtitle }}</p>
                        <div class="hero-btns">
                            <router-link v-if="banner.cta_text" :to="banner.cta_url || '/products'" class="btn btn-primary">
                                {{ banner.cta_text }}
                                <ArrowRight :size="16" />
                            </router-link>
                            <button
                                v-if="banner.secondary_cta_url === '#offers'"
                                type="button"
                                class="btn"
                                :class="banner.theme === 'light' ? 'btn-dark' : 'btn-outline-light'"
                                @click="store.openOffers()"
                            >
                                <Tag :size="15" />
                                {{ banner.secondary_cta_text || 'অফার দেখুন' }}
                            </button>
                            <a
                                v-else-if="banner.secondary_cta_text"
                                :href="banner.secondary_cta_url"
                                class="btn"
                                :class="banner.theme === 'light' ? 'btn-dark' : 'btn-outline-light'"
                            >
                                {{ banner.secondary_cta_text }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <button v-if="banners.length > 1" type="button" class="slider-arrow prev" aria-label="Previous Banner" @click="prevSlide">
                <ChevronLeft :size="20" />
            </button>
            <button v-if="banners.length > 1" type="button" class="slider-arrow next" aria-label="Next Banner" @click="nextSlide">
                <ChevronRight :size="20" />
            </button>

            <div v-if="banners.length > 1" class="slider-dots">
                <button
                    v-for="(banner, index) in banners"
                    :key="banner.id"
                    type="button"
                    class="slider-dot"
                    :class="{ active: index === activeSlide }"
                    :aria-label="`Go to banner ${index + 1}`"
                    @click="activeSlide = index"
                ></button>
            </div>
        </section>

        <!-- Trust Strip -->
        <section class="trust-strip">
            <div class="container trust-grid">
                <div class="trust-item">
                    <div class="trust-icon"><ShieldCheck :size="20" /></div>
                    <div>
                        <strong>BSTI অনুমোদিত মান</strong>
                        <span>BDS: 512 · ১০০% নিরাপদ ও বাংলাদেশি</span>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon"><Building2 :size="20" /></div>
                    <div>
                        <strong>B2C খুচরা ও B2B পাইকারি</strong>
                        <span>রেস্টুরেন্ট ও ডিলার কার্টন রেট</span>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon"><CreditCard :size="20" /></div>
                    <div>
                        <strong>ডুয়াল পেমেন্ট সুবিধা</strong>
                        <span>API গেটওয়ে ও পার্সোনাল bKash/Nagad/Rocket</span>
                    </div>
                </div>
                <div class="trust-item">
                    <div class="trust-icon"><Truck :size="20" /></div>
                    <div>
                        <strong>সারা দেশে দ্রুত ডেলিভারি</strong>
                        <span>৳{{ store.state.settings.free_delivery_min || '1500' }}+ অর্ডারে ফ্রি ডেলিভারি</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">আমাদের ক্যাটাগরি</span>
                        <h2 class="section-title">পণ্য বেছে নিন</h2>
                    </div>
                    <router-link to="/products" class="btn btn-outline btn-sm">সব প্রোডাক্ট</router-link>
                </div>

                <div class="cat-grid">
                    <router-link
                        v-for="cat in store.state.categories"
                        :key="cat.id"
                        :to="`/products?category=${cat.slug}`"
                        class="cat-card"
                    >
                        <img :src="cat.image_url || '/images/joy/product-hot-tomato-sauce.jpg'" :alt="cat.name" class="cat-img" />
                        <div>
                            <h3>{{ cat.name }}</h3>
                            <p>{{ cat.description }}</p>
                        </div>
                    </router-link>
                </div>
            </div>
        </section>

        <!-- Products Grid (Dynamic Weights + B2C/B2B Toggle) -->
        <section id="products" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">{{ cart.state.mode === 'b2b' ? 'পাইকারি / B2B ক্যাটালগ' : 'জনপ্রিয় প্রোডাক্টস' }}</span>
                        <h2 class="section-title">
                            {{ cart.state.mode === 'b2b' ? 'হোলসেল ও রেস্টুরেন্ট রেট' : 'আমাদের সেরা পণ্যসমূহ' }}
                        </h2>
                    </div>

                    <div class="filter-tabs">
                        <button
                            type="button"
                            class="filter-tab"
                            :class="{ active: activeCategory === 'all' }"
                            @click="activeCategory = 'all'"
                        >
                            সবগুলো
                        </button>
                        <button
                            v-for="cat in store.state.categories"
                            :key="cat.id"
                            type="button"
                            class="filter-tab"
                            :class="{ active: activeCategory === cat.slug }"
                            @click="activeCategory = cat.slug"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>

                <div class="products-grid">
                    <ProductCard
                        v-for="product in filteredProducts"
                        :key="product.id"
                        :product="product"
                    />
                </div>
            </div>
        </section>

        <!-- Offer & Coupon Strip -->
        <section id="offers" class="section">
            <div class="container">
                <div class="offer-banner">
                    <div>
                        <span class="badge" style="background: rgba(255,255,255,0.2); color: #fff; margin-bottom: 10px;">
                            <Tag :size="13" /> বিশেষ অফার ও কুপন
                        </span>
                        <h2>{{ featuredCoupon?.title || 'আজকের সব অফার একসাথে দেখুন!' }}</h2>
                        <p>{{ featuredCoupon?.description || 'খুচরা ও পাইকারি অর্ডারে স্পেশাল কুপন কোড ব্যবহার করে ছাড় নিন।' }}</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <button v-if="featuredCoupon" type="button" class="coupon-chip-btn" @click="copyCoupon(featuredCoupon.code)">
                            {{ featuredCoupon.code }}
                            <Copy :size="15" />
                        </button>
                        <button type="button" class="btn btn-gold" @click="store.openOffers()">
                            সব অফার মডাল খুলুন
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- YouTuber Product Videos Showcase -->
        <section id="videos" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">YouTube রিভিউ ও রেসিপি</span>
                        <h2 class="section-title">ভিডিওতে দেখুন JOY পণ্য</h2>
                    </div>
                </div>

                <div class="videos-grid">
                    <article
                        v-for="video in store.state.videos"
                        :key="video.id"
                        class="video-card"
                        @click="store.openVideo(video)"
                    >
                        <div class="video-thumb">
                            <img :src="video.thumbnail_url || '/images/joy/banner-hot-sauce.jpg'" :alt="video.title" />
                            <div class="play-circle"><Play :size="22" fill="currentColor" /></div>
                            <span v-if="video.duration_label" class="video-duration">{{ video.duration_label }}</span>
                        </div>
                        <div class="video-info">
                            <h3>{{ video.title }}</h3>
                            <span class="video-channel">{{ video.channel_name }}</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Recipes & Blog -->
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">রেসিপি ও ব্লগ</span>
                        <h2 class="section-title">জয় কিচেন ও ব্র্যান্ড নিউজ</h2>
                    </div>
                    <router-link to="/blog" class="btn btn-outline btn-sm">সব ব্লগ পড়ুন</router-link>
                </div>

                <div class="blog-grid">
                    <router-link
                        v-for="post in store.state.blogs.slice(0, 3)"
                        :key="post.id"
                        :to="`/blog/${post.slug}`"
                        class="blog-card"
                    >
                        <img :src="post.cover_image || '/images/joy/blog-chicken.jpg'" :alt="post.title" class="blog-cover" />
                        <div class="blog-body">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="badge badge-red">{{ post.category }}</span>
                                <span class="subtle" style="font-size: 12px;">{{ post.read_time }}</span>
                            </div>
                            <h3>{{ post.title }}</h3>
                            <p>{{ post.excerpt }}</p>
                        </div>
                    </router-link>
                </div>
            </div>
        </section>
    </div>
</template>
