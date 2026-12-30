<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import {
    ChevronLeft,
    ChevronRight,
    ShieldCheck,
    Truck,
    Wallet,
    Building2,
    Play,
    ArrowRight,
    Copy,
    Check,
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
const copied = ref(false);
let sliderTimer = null;

const banners = computed(() => store.state.banners || []);
const filteredProducts = computed(() => {
    const list = store.state.products || [];
    if (activeCategory.value === 'all') return list;
    return list.filter((p) => p.category?.slug === activeCategory.value);
});

const leadVideo = computed(() => store.state.videos?.[0] || null);
const sideVideos = computed(() => (store.state.videos || []).slice(1, 4));
const leadPost = computed(() => store.state.blogs?.[0] || null);
const sidePosts = computed(() => (store.state.blogs || []).slice(1, 3));
const featuredCoupon = computed(() => store.state.coupons?.[0] || null);

const slideLabel = computed(() => {
    const curr = String(activeSlide.value + 1).padStart(2, '0');
    const total = String(banners.value.length || 1).padStart(2, '0');
    return `${curr} / ${total}`;
});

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
        // ignore
    }
    copied.value = true;
    toast.success(`কুপন ${code} কপি হয়েছে।`);
    setTimeout(() => (copied.value = false), 2000);
}

onMounted(() => {
    sliderTimer = setInterval(nextSlide, 6000);
});
onUnmounted(() => {
    if (sliderTimer) clearInterval(sliderTimer);
});
</script>

<template>
    <div>
        <!-- Full-width Animated Hero Banner -->
        <section class="hero-slider" aria-label="Featured Banners">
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
                        <span v-if="banner.badge" class="hero-kicker">{{ banner.badge }}</span>
                        <h1 class="hero-slide-title">{{ banner.title }}</h1>
                        <p class="hero-slide-sub">{{ banner.subtitle }}</p>
                        <div class="hero-btns">
                            <router-link v-if="banner.cta_text" :to="banner.cta_url || '/products'" class="btn btn-primary">
                                {{ banner.cta_text }}
                                <ArrowRight :size="15" />
                            </router-link>
                            <button
                                v-if="banner.secondary_cta_url === '#offers'"
                                type="button"
                                class="btn"
                                :class="banner.theme === 'light' ? 'btn-dark' : 'btn-outline-light'"
                                @click="store.openOffers()"
                            >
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

            <div v-if="banners.length > 1" class="slider-dots">
                <button
                    v-for="(banner, index) in banners"
                    :key="banner.id"
                    type="button"
                    class="slider-dot"
                    :class="{ active: index === activeSlide }"
                    :aria-label="`Banner ${index + 1}`"
                    @click="activeSlide = index"
                ></button>
            </div>

            <div v-if="banners.length > 1" class="slider-controls">
                <span class="slider-counter">{{ slideLabel }}</span>
                <button type="button" class="slider-arrow" aria-label="Previous" @click="prevSlide">
                    <ChevronLeft :size="18" />
                </button>
                <button type="button" class="slider-arrow" aria-label="Next" @click="nextSlide">
                    <ChevronRight :size="18" />
                </button>
            </div>
        </section>

        <!-- Clean Hairline Utility Spec Strip -->
        <section class="spec-strip">
            <div class="container spec-grid">
                <div class="spec-cell">
                    <ShieldCheck :size="20" class="spec-icon" />
                    <div>
                        <strong>BSTI অনুমোদিত (BDS: 512)</strong>
                        <span>নারায়ণগঞ্জ কারখানায় প্রস্তুত</span>
                    </div>
                </div>
                <div class="spec-cell">
                    <Building2 :size="20" class="spec-icon" />
                    <div>
                        <strong>খুচরা ও পাইকারি সাপ্লাই</strong>
                        <span>৫০০ গ্রাম বোতল থেকে ৪.৫ কেজি জার</span>
                    </div>
                </div>
                <div class="spec-cell">
                    <Wallet :size="20" class="spec-icon" />
                    <div>
                        <strong>bKash, Nagad, Rocket ও COD</strong>
                        <span>পার্সোনাল নম্বর ও অনলাইন গেটওয়ে</span>
                    </div>
                </div>
                <div class="spec-cell">
                    <Truck :size="20" class="spec-icon" />
                    <div>
                        <strong>সারা দেশে ডেলিভারি</strong>
                        <span>৳{{ store.state.settings.free_delivery_min || '1500' }}+ অর্ডারে ফ্রি</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Asymmetric Brand Lines Split -->
        <section class="section" style="padding-bottom: 12px;">
            <div class="container line-split">
                <router-link to="/products?category=sauces" class="line-panel">
                    <img src="/images/joy/banner-wholesale.jpg" alt="JOY Sauces Line" />
                    <div class="line-panel-scrim-red"></div>
                    <div class="line-panel-body">
                        <h3>জয় সস সিরিজ</h3>
                        <p>হট টমেটো সস ও চিলি সস — বাসার টেবিল থেকে রেস্টুরেন্টের ৪.৫ কেজি জার।</p>
                        <span class="line-panel-cta">সস দেখুন <ArrowRight :size="15" /></span>
                    </div>
                </router-link>

                <router-link to="/products?category=edible-gel" class="line-panel">
                    <img src="/images/joy/banner-fruitila.jpg" alt="Laboni Fruitila Line" />
                    <div class="line-panel-scrim-gold"></div>
                    <div class="line-panel-body">
                        <h3>লাবনী ফ্রুটিলা</h3>
                        <p>ম্যাঙ্গো ও লিচি এডিবল জেল এবং পপসিকল ড্রিংকস — ৩০/৩৫ গ্রাম জার।</p>
                        <span class="line-panel-cta">ফ্রুটিলা দেখুন <ArrowRight :size="15" /></span>
                    </div>
                </router-link>
            </div>
        </section>

        <!-- Products Shelf with Inline B2C/B2B Switch -->
        <section id="products" class="section">
            <div class="container">
                <div class="section-head" style="margin-bottom: 16px;">
                    <div>
                        <h2 class="section-title">আমাদের পণ্যসমূহ</h2>
                        <p class="section-sub">প্রতিটি পণ্যে পছন্দের ওজন/প্যাক বেছে নিয়ে দাম দেখুন।</p>
                    </div>
                    <div class="mode-switch" role="group" aria-label="Pricing mode">
                        <button type="button" class="mode-btn" :class="{ active: cart.state.mode === 'b2c' }" @click="cart.setMode('b2c')">
                            খুচরা (B2C)
                        </button>
                        <button type="button" class="mode-btn b2b" :class="{ active: cart.state.mode === 'b2b' }" @click="cart.setMode('b2b')">
                            পাইকারি (B2B)
                        </button>
                    </div>
                </div>

                <div class="catalog-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="filter-tab" :class="{ active: activeCategory === 'all' }" @click="activeCategory = 'all'">
                            সবগুলো ({{ store.state.products.length }})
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
                    <router-link to="/wholesale" class="subtle" style="font-size: 13.5px; font-weight: 600;">
                        রেস্টুরেন্ট ও ডিলার কোটেশন →
                    </router-link>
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

        <!-- Printed-Voucher Style Offer Strip -->
        <section v-if="featuredCoupon" id="offers" style="padding: 0 0 56px;">
            <div class="container">
                <div class="voucher-strip">
                    <div>
                        <span class="badge badge-red" style="margin-bottom: 6px;">অ্যাক্টিভ কুপন</span>
                        <h2>{{ featuredCoupon.title }}</h2>
                        <p>{{ featuredCoupon.description }}</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="voucher-code-box" @click="copyCoupon(featuredCoupon.code)">
                            <span>{{ featuredCoupon.code }}</span>
                            <component :is="copied ? Check : Copy" :size="15" />
                        </button>
                        <button type="button" class="btn btn-dark" @click="store.openOffers()">
                            আরও অফার ({{ store.state.coupons.length }})
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Asymmetric Video Magazine Layout -->
        <section v-if="leadVideo" id="videos" class="section section-white">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">ভিডিও রিভিউ ও রান্নায় ব্যবহার</h2>
                        <p class="section-sub">ক্লিক করলেই সাইটের ভেতরেই YouTube ভিডিও চালু হবে।</p>
                    </div>
                </div>

                <div class="video-editorial">
                    <article class="video-lead" @click="store.openVideo(leadVideo)">
                        <img :src="leadVideo.thumbnail_url || '/images/joy/banner-hot-sauce.jpg'" :alt="leadVideo.title" />
                        <div class="video-lead-scrim"></div>
                        <div class="video-lead-body">
                            <span class="play-btn-inline">
                                <Play :size="13" fill="currentColor" /> ভিডিও চালান · {{ leadVideo.duration_label || 'YouTube' }}
                            </span>
                            <h3>{{ leadVideo.title }}</h3>
                            <span>{{ leadVideo.channel_name }}</span>
                        </div>
                    </article>

                    <div class="video-stack">
                        <article
                            v-for="video in sideVideos"
                            :key="video.id"
                            class="video-row"
                            @click="store.openVideo(video)"
                        >
                            <div class="video-row-thumb">
                                <img :src="video.thumbnail_url || '/images/joy/banner-fruitila.jpg'" :alt="video.title" />
                                <div class="play-mini"><Play :size="14" fill="currentColor" /></div>
                            </div>
                            <div>
                                <h4>{{ video.title }}</h4>
                                <span class="video-channel">{{ video.channel_name }} · {{ video.duration_label }}</span>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Asymmetric Kitchen Journal / Blog -->
        <section v-if="leadPost" class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">রেসিপি ও জয় কিচেন নোটস</h2>
                        <p class="section-sub">সহজ রান্নার কৌশল ও পাইকারি টিপস।</p>
                    </div>
                    <router-link to="/blog" class="btn btn-outline btn-sm">সব লেখা দেখুন</router-link>
                </div>

                <div class="journal-layout">
                    <router-link :to="`/blog/${leadPost.slug}`" class="journal-lead">
                        <img :src="leadPost.cover_image || '/images/joy/blog-chicken.jpg'" :alt="leadPost.title" />
                        <div class="journal-lead-body">
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <span class="badge badge-red">{{ leadPost.category }}</span>
                                <span class="subtle" style="font-size: 12.5px;">{{ leadPost.read_time }}</span>
                            </div>
                            <h3>{{ leadPost.title }}</h3>
                            <p>{{ leadPost.excerpt }}</p>
                        </div>
                    </router-link>

                    <div class="journal-side">
                        <router-link
                            v-for="post in sidePosts"
                            :key="post.id"
                            :to="`/blog/${post.slug}`"
                            class="journal-side-card"
                        >
                            <img :src="post.cover_image || '/images/joy/banner-wholesale.jpg'" :alt="post.title" />
                            <div class="journal-side-body">
                                <span class="badge badge-neutral" style="width: fit-content;">{{ post.category }}</span>
                                <h3>{{ post.title }}</h3>
                                <p>{{ post.excerpt }}</p>
                            </div>
                        </router-link>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
