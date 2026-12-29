<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import {
    ShoppingCart,
    Tag,
    Menu,
    X,
    Trash2,
    Copy,
    Check,
    Phone,
    Mail,
    MapPin,
    Facebook,
    Youtube,
    Lock,
    ArrowRight,
} from 'lucide-vue-next';
import { useStore } from '@/stores/store';
import { useCart } from '@/stores/cart';
import { useToast } from '@/stores/toast';

const router = useRouter();
const store = useStore();
const cart = useCart();
const toast = useToast();

const mobileMenuOpen = ref(false);
const copiedCode = ref('');

const youtubeEmbedUrl = computed(() => {
    const v = store.state.activeVideo;
    if (!v || !v.youtube_id) return '';
    return `https://www.youtube.com/embed/${v.youtube_id}?autoplay=1&rel=0`;
});

async function copyCoupon(code) {
    try {
        await navigator.clipboard.writeText(code);
        copiedCode.value = code;
        toast.success(`কুপন কোড ${code} কপি হয়েছে!`);
        setTimeout(() => (copiedCode.value = ''), 2000);
    } catch {
        toast.success(`কুপন কোড: ${code}`);
    }
}

function goCheckout() {
    cart.state.drawerOpen = false;
    router.push('/checkout');
}

onMounted(() => {
    store.loadBootstrap();
});
</script>

<template>
    <div>
        <!-- Top Announcement Bar -->
        <div class="announce-bar">
            <div class="container announce-inner">
                <span>{{ store.state.settings.announcement_text || 'JOY10 কুপন কোডে ১০% ছাড় · রেস্টুরেন্ট ও পাইকারি অর্ডারে BOSSB2B!' }}</span>
                <button type="button" class="announce-offer-btn" @click="store.openOffers()">
                    <Tag :size="13" />
                    সব অফার দেখুন
                </button>
            </div>
        </div>

        <!-- Sticky Header -->
        <header class="store-header">
            <div class="container store-header-inner">
                <router-link to="/" class="brand-link" @click="mobileMenuOpen = false">
                    <img
                        :src="store.state.settings.logo_url || '/images/joy/joy-logo.jpg'"
                        alt="JOY Food & Beverage"
                        class="brand-logo-img"
                    />
                    <div class="brand-title-wrap">
                        <span class="brand-title-main">{{ store.state.settings.brand_name || 'JOY Food & Beverage' }}</span>
                        <span class="brand-title-sub">{{ store.state.settings.tagline || 'সস এর Boss' }}</span>
                    </div>
                </router-link>

                <nav class="store-nav" :class="{ open: mobileMenuOpen }" @click="mobileMenuOpen = false">
                    <router-link to="/">হোম</router-link>
                    <router-link to="/products">প্রোডাক্টস</router-link>
                    <router-link to="/wholesale">পাইকারি (B2B)</router-link>
                    <router-link to="/blog">রেসিপি ও ব্লগ</router-link>
                    <router-link to="/about">আমাদের সম্পর্কে</router-link>
                    <router-link to="/contact">যোগাযোগ</router-link>
                </nav>

                <div class="header-actions">
                    <div class="mode-switch" role="group" aria-label="Order pricing mode">
                        <button
                            type="button"
                            class="mode-btn"
                            :class="{ active: cart.state.mode === 'b2c' }"
                            @click="cart.setMode('b2c')"
                        >
                            খুচরা
                        </button>
                        <button
                            type="button"
                            class="mode-btn b2b"
                            :class="{ active: cart.state.mode === 'b2b' }"
                            @click="cart.setMode('b2b')"
                        >
                            পাইকারি
                        </button>
                    </div>

                    <button type="button" class="cart-btn" @click="cart.state.drawerOpen = true">
                        <ShoppingCart :size="17" />
                        <span class="cart-count">{{ cart.itemCount.value }}</span>
                    </button>

                    <router-link to="/admin" class="btn btn-outline btn-icon" title="Admin Panel">
                        <Lock :size="15" />
                    </router-link>

                    <button
                        type="button"
                        class="btn btn-outline btn-icon mobile-toggle"
                        aria-label="Toggle Menu"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                    >
                        <component :is="mobileMenuOpen ? X : Menu" :size="18" />
                    </button>
                </div>
            </div>
        </header>

        <main>
            <router-view />
        </main>

        <!-- Footer -->
        <footer class="store-footer">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                            <img :src="store.state.settings.logo_url || '/images/joy/joy-logo.jpg'" alt="JOY Logo" style="height: 44px; border-radius: 6px; background: #fff; padding: 2px;" />
                            <div>
                                <div style="font-weight: 800; color: #fff; font-size: 18px;">{{ store.state.settings.brand_name || 'JOY Food & Beverage' }}</div>
                                <div style="font-size: 12px; color: var(--joy-gold);">{{ store.state.settings.manufacturer || 'লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস' }}</div>
                            </div>
                        </div>
                        <p style="font-size: 14px; line-height: 1.65;">
                            {{ store.state.settings.bsti_note || 'BSTI অনুমোদিত · BDS: 512 · ১০০% বাংলাদেশি পণ্য।' }}
                            খুচরা (B2C) এবং রেস্টুরেন্ট ও ডিলার পাইকারি (B2B) অর্ডার করুন সহজেই।
                        </p>
                    </div>

                    <div>
                        <h4>দ্রুত লিংক</h4>
                        <div class="footer-list">
                            <router-link to="/products">সকল প্রোডাক্টস</router-link>
                            <router-link to="/wholesale">পাইকারি ও ডিলার (B2B)</router-link>
                            <router-link to="/blog">রেসিপি ও ব্লগ</router-link>
                            <a href="#" @click.prevent="store.openOffers()">অফার ও কুপন কোড</a>
                            <router-link to="/admin">অ্যাডমিন প্যানেল</router-link>
                        </div>
                    </div>

                    <div>
                        <h4>পেমেন্ট ও সহায়তা</h4>
                        <div class="footer-list">
                            <span>bKash · Nagad · Rocket (Personal)</span>
                            <span>SSLCommerz / Merchant API</span>
                            <span>Cash on Delivery (সারা দেশে)</span>
                            <router-link to="/contact">যোগাযোগ ও সাপোর্ট</router-link>
                        </div>
                    </div>

                    <div>
                        <h4>যোগাযোগের ঠিকানা</h4>
                        <div class="footer-list">
                            <div style="display: flex; gap: 8px; align-items: flex-start;">
                                <MapPin :size="16" style="margin-top: 3px; color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.address || 'চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <Phone :size="15" style="color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.contact_phone || '01700-000000' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <Mail :size="15" style="color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.contact_email || 'joyfoodbeverage@gmail.com' }}</span>
                            </div>
                            <div style="display: flex; gap: 10px; margin-top: 8px;">
                                <a
                                    :href="store.state.settings.facebook_url || 'https://www.facebook.com/profile.php?id=61587822448111&mibextid=ZbWKwLm'"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-sm btn-outline-light"
                                >
                                    <Facebook :size="14" />
                                    Facebook Page
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <span>© {{ new Date().getFullYear() }} {{ store.state.settings.brand_name || 'JOY Food & Beverage' }}. সর্বস্বত্ব সংরক্ষিত।</span>
                    <span>Powered by PHP 8.4 · Laravel 13 · Vue 3 · MySQL</span>
                </div>
            </div>
        </footer>

        <!-- Floating Offer Trigger -->
        <button v-if="store.state.coupons.length && $route.name !== 'checkout'" type="button" class="floating-offer-btn" @click="store.openOffers()">
            <Tag :size="15" />
            <span>অফার ({{ store.state.coupons.length }})</span>
        </button>

        <!-- Offers / Coupons Modal -->
        <div v-if="store.state.offerModalOpen" class="modal-backdrop" @click.self="store.closeOffers()">
            <div class="modal-dialog" role="dialog" aria-modal="true" aria-label="Offers and Coupons">
                <div class="modal-header">
                    <div>
                        <h3>চলমান অফার ও কুপন কোড</h3>
                        <p class="subtle" style="font-size: 13px;">কুপন কোড কপি করে চেকআউটে ব্যবহার করুন।</p>
                    </div>
                    <button type="button" class="btn btn-ghost btn-icon" @click="store.closeOffers()">
                        <X :size="18" />
                    </button>
                </div>
                <div class="modal-body">
                    <div v-if="!store.state.coupons.length" class="empty-state">বর্তমানে কোনো সক্রিয় অফার নেই।</div>
                    <div v-for="coupon in store.state.coupons" :key="coupon.id" class="offer-card-item">
                        <div style="flex: 1; min-width: 200px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                <strong style="font-size: 16px;">{{ coupon.title }}</strong>
                                <span class="badge" :class="coupon.applies_to === 'b2b' ? 'badge-info' : 'badge-green'">
                                    {{ coupon.applies_to === 'all' ? 'B2C & B2B' : coupon.applies_to.toUpperCase() }}
                                </span>
                            </div>
                            <p class="muted" style="font-size: 13.5px;">{{ coupon.description }}</p>
                            <div class="subtle" style="font-size: 12px; margin-top: 4px;">
                                ন্যূনতম অর্ডার: {{ store.formatPrice(coupon.min_order_amount) }}
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="offer-code-pill">{{ coupon.code }}</span>
                            <button type="button" class="btn btn-primary btn-sm" @click="copyCoupon(coupon.code)">
                                <component :is="copiedCode === coupon.code ? Check : Copy" :size="14" />
                                {{ copiedCode === coupon.code ? 'কপি হয়েছে' : 'কপি' }}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" @click="store.closeOffers()">বন্ধ করুন</button>
                    <router-link to="/products" class="btn btn-primary" @click="store.closeOffers()">শপিং শুরু করুন</router-link>
                </div>
            </div>
        </div>

        <!-- YouTube Video Lightbox Modal -->
        <div v-if="store.state.activeVideo" class="modal-backdrop" @click.self="store.closeVideo()">
            <div class="modal-dialog video-dialog" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <h3>{{ store.state.activeVideo.title }}</h3>
                        <p style="font-size: 12.5px; color: rgba(255,255,255,0.65);">{{ store.state.activeVideo.channel_name }}</p>
                    </div>
                    <button type="button" class="btn btn-ghost btn-icon" style="color: #fff;" @click="store.closeVideo()">
                        <X :size="20" />
                    </button>
                </div>
                <div class="video-iframe-wrap">
                    <iframe
                        v-if="youtubeEmbedUrl"
                        :src="youtubeEmbedUrl"
                        title="JOY YouTube Video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
                <div style="padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <router-link
                        v-if="store.state.activeVideo.product"
                        :to="`/products/${store.state.activeVideo.product.slug}`"
                        class="btn btn-gold btn-sm"
                        @click="store.closeVideo()"
                    >
                        প্রোডাক্টটি দেখুন: {{ store.state.activeVideo.product.name }}
                    </router-link>
                    <a
                        :href="store.state.activeVideo.youtube_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline-light btn-sm"
                    >
                        <Youtube :size="15" />
                        YouTube-এ খুলুন
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide-over Cart Drawer -->
        <div v-if="cart.state.drawerOpen" class="drawer-backdrop" @click.self="cart.state.drawerOpen = false">
            <aside class="drawer-panel" role="dialog" aria-label="Shopping Cart">
                <div class="drawer-head">
                    <div>
                        <h3 style="font-size: 19px;">আপনার কার্ট ({{ cart.itemCount.value }})</h3>
                        <span class="badge" :class="cart.state.mode === 'b2b' ? 'badge-gold' : 'badge-red'">
                            {{ cart.state.mode === 'b2b' ? 'পাইকারি (B2B) রেট' : 'খুচরা (B2C) রেট' }}
                        </span>
                    </div>
                    <button type="button" class="btn btn-ghost btn-icon" @click="cart.state.drawerOpen = false">
                        <X :size="20" />
                    </button>
                </div>

                <div class="drawer-body">
                    <div v-if="!cart.state.items.length" class="empty-state">
                        আপনার কার্টটি এখনো খালি। প্রোডাক্ট যোগ করুন!
                    </div>
                    <div v-for="item in cart.state.items" :key="item.variant_id" class="drawer-item">
                        <img :src="item.image_url || '/images/joy/product-hot-tomato-sauce.jpg'" :alt="item.product_name" />
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 700; font-size: 14px; line-height: 1.3;">{{ item.product_name }}</div>
                            <div class="subtle" style="font-size: 12px; margin: 2px 0 6px;">ওজন/প্যাক: {{ item.weight_label }}</div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                <div class="qty-control">
                                    <button type="button" @click="cart.updateQty(item.variant_id, item.quantity - 1)">-</button>
                                    <span>{{ item.quantity }}</span>
                                    <button type="button" @click="cart.updateQty(item.variant_id, item.quantity + 1)">+</button>
                                </div>
                                <strong style="color: var(--joy-red);">
                                    {{ store.formatPrice(cart.getUnitPrice(item) * item.quantity) }}
                                </strong>
                                <button type="button" class="btn btn-ghost btn-icon" @click="cart.removeItem(item.variant_id)">
                                    <Trash2 :size="14" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="cart.state.items.length" class="drawer-foot">
                    <div class="summary-line">
                        <span>সাবটোটাল ({{ cart.state.mode.toUpperCase() }})</span>
                        <strong>{{ store.formatPrice(cart.subtotal.value) }}</strong>
                    </div>
                    <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 10px;" @click="goCheckout">
                        চেকআউট করুন
                        <ArrowRight :size="16" />
                    </button>
                </div>
            </aside>
        </div>
    </div>
</template>
