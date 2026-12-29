<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { ShoppingCart, ShieldCheck, ArrowLeft, Play } from 'lucide-vue-next';
import api from '@/services/api';
import { useStore } from '@/stores/store';
import { useCart } from '@/stores/cart';
import { useToast } from '@/stores/toast';
import ProductCard from '@/components/ProductCard.vue';

const route = useRoute();
const store = useStore();
const cart = useCart();
const toast = useToast();

const product = ref(null);
const related = ref([]);
const loading = ref(true);
const activeImg = ref('');
const selectedVariantId = ref(null);
const qty = ref(1);

const selectedVariant = computed(() => {
    const list = product.value?.variants || [];
    return list.find((v) => v.id === selectedVariantId.value) || list[0] || null;
});

const unitPrice = computed(() => {
    const v = selectedVariant.value;
    if (!v) return 0;
    return cart.state.mode === 'b2b' ? v.wholesale_price : (v.sale_price || v.retail_price);
});

async function load(slug) {
    loading.value = true;
    try {
        const { data } = await api.get(`/store/products/${slug}`);
        product.value = data.data;
        related.value = data.related || [];
        activeImg.value = product.value.image_url;
        const def = product.value.variants?.find((v) => v.is_default) || product.value.variants?.[0];
        selectedVariantId.value = def?.id || null;
        qty.value = cart.state.mode === 'b2b' ? (def?.min_wholesale_qty || 1) : 1;
        document.title = `${product.value.name} — JOY`;
    } finally {
        loading.value = false;
    }
}

function addToCart() {
    if (!product.value || !selectedVariant.value) return;
    cart.addItem(product.value, selectedVariant.value, qty.value);
    toast.success(`${product.value.name} কার্টে যোগ হয়েছে!`);
}

watch(() => route.params.slug, (s) => { if (s) load(s); });
onMounted(() => load(route.params.slug));
</script>

<template>
    <div class="container" style="padding-top: 24px;">
        <router-link to="/products" class="btn btn-ghost btn-sm" style="margin-bottom: 12px;">
            <ArrowLeft :size="15" /> প্রোডাক্ট তালিকায় ফিরুন
        </router-link>

        <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>

        <template v-else-if="product">
            <div class="detail-grid">
                <div>
                    <div class="detail-main-img">
                        <img :src="activeImg || product.image_url" :alt="product.name" />
                    </div>
                    <div v-if="product.gallery?.length > 1" class="detail-thumbs">
                        <img
                            v-for="img in product.gallery"
                            :key="img"
                            :src="img"
                            class="detail-thumb"
                            :class="{ active: activeImg === img }"
                            @click="activeImg = img"
                        />
                    </div>
                </div>

                <div class="detail-box form-stack">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <span class="badge badge-red">{{ product.category?.name }}</span>
                        <span v-if="product.bsti_code" class="badge badge-green">
                            <ShieldCheck :size="13" /> {{ product.bsti_code }}
                        </span>
                    </div>

                    <h1 style="font-size: 28px; font-weight: 800;">{{ product.name }}</h1>
                    <p class="muted">{{ product.short_description }}</p>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px;">ওজন / প্যাক সাইজ নির্বাচন করুন (ডাইনামিক):</label>
                        <div class="variant-pills">
                            <button
                                v-for="v in product.variants"
                                :key="v.id"
                                type="button"
                                class="variant-pill"
                                :class="{ active: selectedVariant?.id === v.id }"
                                @click="selectedVariantId = v.id; if (cart.state.mode === 'b2b') qty = v.min_wholesale_qty;"
                            >
                                {{ v.weight_label }}
                            </button>
                        </div>
                    </div>

                    <div v-if="selectedVariant" style="padding: 14px; border-radius: 10px; background: var(--bg); border: 1px solid var(--border);">
                        <div style="display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <span class="price-main" :class="{ b2b: cart.state.mode === 'b2b' }" style="font-size: 28px;">
                                    {{ store.formatPrice(unitPrice) }}
                                </span>
                                <span v-if="cart.state.mode === 'b2c' && selectedVariant.sale_price" class="price-strike">
                                    {{ store.formatPrice(selectedVariant.retail_price) }}
                                </span>
                            </div>
                            <span class="badge badge-green">স্টকে আছে: {{ selectedVariant.stock }}</span>
                        </div>
                        <div style="font-size: 13px; color: var(--ink-muted); margin-top: 6px;">
                            পাইকারি (B2B) রেট: <strong>{{ store.formatPrice(selectedVariant.wholesale_price) }}</strong>
                            (ন্যূনতম {{ selectedVariant.min_wholesale_qty }} টি)
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <div class="qty-control" style="height: 44px;">
                            <button type="button" style="width: 36px; height: 44px;" @click="qty = Math.max(1, qty - 1)">-</button>
                            <span style="min-width: 44px;">{{ qty }}</span>
                            <button type="button" style="width: 36px; height: 44px;" @click="qty++">+</button>
                        </div>
                        <button type="button" class="btn btn-primary" style="flex: 1; height: 44px;" @click="addToCart">
                            <ShoppingCart :size="17" />
                            কার্টে যোগ করুন
                        </button>
                    </div>

                    <div style="border-top: 1px solid var(--border); padding-top: 14px;">
                        <strong style="display: block; margin-bottom: 6px;">বিস্তারিত বিবরণ</strong>
                        <p class="muted" style="white-space: pre-line; font-size: 14.5px;">{{ product.description }}</p>
                    </div>

                    <div v-if="product.ingredients" style="border-top: 1px solid var(--border); padding-top: 14px;">
                        <strong style="display: block; margin-bottom: 6px;">উপাদান (Ingredients)</strong>
                        <p class="subtle" style="font-size: 13px;">{{ product.ingredients }}</p>
                    </div>
                </div>
            </div>

            <!-- Related Videos -->
            <section v-if="product.videos?.length" style="padding-bottom: 48px;">
                <h2 class="section-title" style="margin-bottom: 18px;">প্রোডাক্ট ভিডিও রিভিউ</h2>
                <div class="videos-grid">
                    <article v-for="video in product.videos" :key="video.id" class="video-card" @click="store.openVideo(video)">
                        <div class="video-thumb">
                            <img :src="video.thumbnail_url || product.image_url" :alt="video.title" />
                            <div class="play-circle"><Play :size="20" fill="currentColor" /></div>
                        </div>
                        <div class="video-info">
                            <h3>{{ video.title }}</h3>
                            <span class="video-channel">{{ video.channel_name }}</span>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Related Products -->
            <section v-if="related.length" style="padding-bottom: 60px;">
                <h2 class="section-title" style="margin-bottom: 20px;">আরও প্রোডাক্ট দেখুন</h2>
                <div class="products-grid">
                    <ProductCard v-for="item in related" :key="item.id" :product="item" />
                </div>
            </section>
        </template>
    </div>
</template>
