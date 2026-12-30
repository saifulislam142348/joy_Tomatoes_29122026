<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import {
    ShoppingBag,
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
    } catch {
        // ignore clipboard denial
    }
    copiedCode.value = code;
    toast.success(`কুপন কোড ${code} কপি হয়েছে।`);
    setTimeout(() => (copiedCode.value = ''), 2000);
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
        <!-- Compact Utility Bar -->
        <div class="utility-bar">
            <div class="container utility-inner">
                <div class="utility-left">
                    <span class="utility-tag">BSTI</span>
                    <span>{{ store.state.settings.bsti_note || 'BDS: 512 · সরাসরি কারখানা থেকে সারা দেশে ডেলিভারি' }}</span>
                </div>
                <div class="utility-right">
                    <a
                        v-if="store.state.settings.contact_phone"
                        :href="`tel:${store.state.settings.contact_phone}`"
                        class="utility-phone"
                    >
                        <Phone :size="13" />
                        <span>{{ store.state.settings.contact_phone }}</span>
                    </a>
                    <button v-if="store.state.coupons.length" type="button" class="utility-link" @click="store.openOffers()">
                        <Tag :size="13" />
                        <span>চলমান অফার ({{ store.state.coupons.length }})</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Clean Retail Header -->
        <header class="store-header">
            <div class="container store-header-inner">
                <router-link to="/" class="brand-link" @click="mobileMenuOpen = false">
                    <img
                        :src="store.state.settings.logo_url || '/images/joy/joy-logo.jpg'"
                        alt="JOY Food & Beverage"
                        class="brand-logo-img"
                    />
                    <div class="brand-title-wrap">
                        <span class="brand-title-main">JOY Food &amp; Beverage</span>
                        <span class="brand-title-sub">সস, জেল ও ফ্লেভার ড্রিংকস</span>
                    </div>
                </router-link>

                <nav class="store-nav" :class="{ open: mobileMenuOpen }" @click="mobileMenuOpen = false">
                    <router-link to="/">হোম</router-link>
                    <router-link to="/products">প্রোডাক্টস</router-link>
                    <router-link to="/wholesale">পাইকারি ও ডিলার</router-link>
                    <button type="button" class="nav-link-btn" @click="store.openOffers()">
                        অফার<span v-if="store.state.coupons.length" class="nav-offer-dot">{{ store.state.coupons.length }}</span>
                    </button>
                    <router-link to="/blog">রেসিপি ও ব্লগ</router-link>
                    <router-link to="/contact">যোগাযোগ</router-link>
                </nav>

                <div class="header-actions">
                    <button type="button" class="cart-btn" @click="cart.state.drawerOpen = true">
                        <ShoppingBag :size="16" />
                        <span class="cart-label-text">ব্যাগ</span>
                        <span class="cart-count">{{ cart.itemCount.value }}</span>
                    </button>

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

        <!-- Authentic Brand Footer (No developer tech text!) -->
        <footer class="store-footer">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <div style="display: flex; align-items: center; gap: 11px; margin-bottom: 12px;">
                            <img :src="store.state.settings.logo_url || '/images/joy/joy-logo.jpg'" alt="JOY" style="height: 40px; border-radius: 4px; background: #fff; padding: 2px;" />
                            <div>
                                <div style="font-weight: 800; color: #fff; font-size: 16.5px;">{{ store.state.settings.brand_name || 'JOY Food & Beverage' }}</div>
                                <div style="font-size: 12px; color: var(--joy-gold);">{{ store.state.settings.manufacturer || 'লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস' }}</div>
                            </div>
                        </div>
                        <p style="font-size: 13.5px; line-height: 1.65;">
                            হট টমেটো সস, চিলি সস, লাবনী ফ্রুটিলা এডিবল জেল ও ফ্লেভার ড্রিংকস — ঘর ও রেস্টুরেন্ট উভয়ের জন্য সরাসরি অর্ডার করুন।
                        </p>
                    </div>

                    <div>
                        <h4>প্রয়োজনীয় লিংক</h4>
                        <div class="footer-list">
                            <router-link to="/products">সব প্রোডাক্টস</router-link>
                            <router-link to="/wholesale">পাইকারি ও ডিলার আবেদন</router-link>
                            <router-link to="/blog">রেসিপি ও কিচেন নোটস</router-link>
                            <router-link to="/about">আমাদের সম্পর্কে</router-link>
                            <a href="#" @click.prevent="store.openOffers()">কুপন ও অফারসমূহ</a>
                        </div>
                    </div>

                    <div>
                        <h4>পেমেন্ট মাধ্যম</h4>
                        <p style="font-size: 13px; margin-bottom: 8px;">অনলাইন গেটওয়ে ও পার্সোনাল নম্বরে পেমেন্ট, সাথে ক্যাশ অন ডেলিভারি:</p>
                        <div class="pay-chip-row">
                            <span class="pay-chip">bKash</span>
                            <span class="pay-chip">Nagad</span>
                            <span class="pay-chip">Rocket</span>
                            <span class="pay-chip">SSLCommerz</span>
                            <span class="pay-chip">COD</span>
                        </div>
                    </div>

                    <div>
                        <h4>কারখানা ও যোগাযোগ</h4>
                        <div class="footer-list">
                            <div style="display: flex; gap: 8px; align-items: flex-start;">
                                <MapPin :size="15" style="margin-top: 3px; color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.address || 'চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <Phone :size="14" style="color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.contact_phone || '01700-000000' }}</span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <Mail :size="14" style="color: var(--joy-gold); flex-shrink: 0;" />
                                <span>{{ store.state.settings.contact_email || 'joyfoodbeverage@gmail.com' }}</span>
                            </div>
                            <a
                                :href="store.state.settings.facebook_url || 'https://www.facebook.com/profile.php?id=61587822448111&mibextid=ZbWKwLm'"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="display: inline-flex; align-items: center; gap: 6px; margin-top: 6px; color: var(--joy-gold); font-weight: 600;"
                            >
                                <Facebook :size="14" />
                                আমাদের Facebook পেজ
                            </a>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <span>© {{ new Date().getFullYear() }} {{ store.state.settings.brand_name || 'JOY Food & Beverage' }}। সর্বস্বত্ব সংরক্ষিত।</span>
                    <router-link to="/admin" style="color: rgba(255,250,242,0.55);">স্টোর অ্যাডমিন</router-link>
                </div>
            </div>
        </footer>

        <!-- Offers / Coupons Modal -->
        <div v-if="store.state.offerModalOpen" class="modal-backdrop" @click.self="store.closeOffers()">
            <div class="modal-dialog" role="dialog" aria-modal="true" aria-label="Offers and Coupons">
                <div class="modal-header">
                    <div>
                        <h3 style="font-size: 19px;">চলমান অফার ও কুপন কোড</h3>
                        <p class="subtle" style="font-size: 13px;">যেকোনো কোড কপি করে চেকআউট পেজে বসিয়ে দিন।</p>
                    </div>
                    <button type="button" class="btn btn-ghost btn-icon" @click="store.closeOffers()">
                        <X :size="18" />
                    </button>
                </div>
                <div class="modal-body">
                    <div v-if="!store.state.coupons.length" class="empty-state">এই মুহূর্তে কোনো কুপন চালু নেই।</div>
                    <div v-for="coupon in store.state.coupons" :key="coupon.id" class="offer-card-item">
                        <div style="flex: 1; min-width: 200px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 3px; flex-wrap: wrap;">
                                <strong style="font-size: 15.5px;">{{ coupon.title }}</strong>
                                <span class="badge" :class="coupon.applies_to === 'b2b' ? 'badge-info' : 'badge-green'">
                                    {{ coupon.applies_to === 'all' ? 'খুচরা ও পাইকারি' : (coupon.applies_to === 'b2b' ? 'পাইকারি (B2B)' : 'খুচরা (B2C)') }}
                                </span>
                            </div>
                            <p class="muted" style="font-size: 13px;">{{ coupon.description }}</p>
                            <div class="subtle" style="font-size: 12px; margin-top: 3px;">
                                ন্যূনতম অর্ডার: {{ store.formatPrice(coupon.min_order_amount) }}
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="offer-code-pill">{{ coupon.code }}</span>
                            <button type="button" class="btn btn-primary btn-sm" @click="copyCoupon(coupon.code)">
                                <component :is="copiedCode === coupon.code ? Check : Copy" :size="14" />
                                {{ copiedCode === coupon.code ? 'কপিড' : 'কপি' }}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline btn-sm" @click="store.closeOffers()">বন্ধ করুন</button>
                    <router-link to="/products" class="btn btn-primary btn-sm" @click="store.closeOffers()">প্রোডাক্ট দেখুন</router-link>
                </div>
            </div>
        </div>

        <!-- YouTube Video Lightbox Modal -->
        <div v-if="store.state.activeVideo" class="modal-backdrop" @click.self="store.closeVideo()">
            <div class="modal-dialog video-dialog" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <div>
                        <h3 style="font-size: 17px;">{{ store.state.activeVideo.title }}</h3>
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
                        title="JOY Product Video"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>
                <div style="padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <router-link
                        v-if="store.state.activeVideo.product"
                        :to="`/products/${store.state.activeVideo.product.slug}`"
                        class="btn btn-gold btn-sm"
                        @click="store.closeVideo()"
                    >
                        {{ store.state.activeVideo.product.name }} দেখুন
                    </router-link>
                    <a
                        :href="store.state.activeVideo.youtube_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline-light btn-sm"
                    >
                        <Youtube :size="15" />
                        YouTube-এ দেখুন
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide-over Cart Drawer -->
        <div v-if="cart.state.drawerOpen" class="drawer-backdrop" @click.self="cart.state.drawerOpen = false">
            <aside class="drawer-panel" role="dialog" aria-label="Shopping Bag">
                <div class="drawer-head">
                    <div>
                        <h3 style="font-size: 18px;">আপনার ব্যাগ ({{ cart.itemCount.value }})</h3>
                        <span class="badge" :class="cart.state.mode === 'b2b' ? 'badge-gold' : 'badge-neutral'">
                            {{ cart.state.mode === 'b2b' ? 'পাইকারি (B2B) হিসাব' : 'খুচরা (B2C) হিসাব' }}
                        </span>
                    </div>
                    <button type="button" class="btn btn-ghost btn-icon" @click="cart.state.drawerOpen = false">
                        <X :size="20" />
                    </button>
                </div>

                <div class="drawer-body">
                    <div v-if="!cart.state.items.length" class="empty-state">
                        ব্যাগে এখনো কোনো প্রোডাক্ট নেই।
                    </div>
                    <div v-for="item in cart.state.items" :key="item.variant_id" class="drawer-item">
                        <img :src="item.image_url || '/images/joy/product-hot-tomato-sauce.jpg'" :alt="item.product_name" />
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 700; font-size: 13.5px; line-height: 1.3;">{{ item.product_name }}</div>
                            <div class="subtle" style="font-size: 12px; margin: 2px 0 6px;">প্যাক: {{ item.weight_label }}</div>
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                <div class="qty-control">
                                    <button type="button" @click="cart.updateQty(item.variant_id, item.quantity - 1)">-</button>
                                    <span>{{ item.quantity }}</span>
                                    <button type="button" @click="cart.updateQty(item.variant_id, item.quantity + 1)">+</button>
                                </div>
                                <strong>{{ store.formatPrice(cart.getUnitPrice(item) * item.quantity) }}</strong>
                                <button type="button" class="btn btn-ghost btn-icon" @click="cart.removeItem(item.variant_id)">
                                    <Trash2 :size="14" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="cart.state.items.length" class="drawer-foot">
                    <div class="summary-line">
                        <span>সাবটোটাল</span>
                        <strong>{{ store.formatPrice(cart.subtotal.value) }}</strong>
                    </div>
                    <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 8px;" @click="goCheckout">
                        অর্ডার সম্পন্ন করুন
                        <ArrowRight :size="15" />
                    </button>
                </div>
            </aside>
        </div>
    </div>
</template>
