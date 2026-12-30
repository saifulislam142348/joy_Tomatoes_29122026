<script setup>
import { ref, computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { Search } from 'lucide-vue-next';
import { useStore } from '@/stores/store';
import { useCart } from '@/stores/cart';
import ProductCard from '@/components/ProductCard.vue';

const route = useRoute();
const store = useStore();
const cart = useCart();

const activeCategory = ref(route.query.category || 'all');
const search = ref('');

watch(() => route.query.category, (val) => {
    activeCategory.value = val || 'all';
});

const filtered = computed(() => {
    let list = store.state.products || [];
    if (activeCategory.value !== 'all') {
        list = list.filter((p) => p.category?.slug === activeCategory.value);
    }
    if (search.value.trim()) {
        const q = search.value.trim().toLowerCase();
        list = list.filter((p) =>
            p.name.toLowerCase().includes(q) || (p.short_description || '').toLowerCase().includes(q)
        );
    }
    return list;
});
</script>

<template>
    <section class="section">
        <div class="container">
            <div class="section-head" style="margin-bottom: 16px;">
                <div>
                    <h1 class="section-title">সকল পণ্যসমূহ</h1>
                    <p class="section-sub">প্রতিটি পণ্যে পছন্দের ওজন/প্যাক বেছে নিয়ে দাম দেখুন।</p>
                </div>

                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <div class="mode-switch" role="group" aria-label="Pricing mode">
                        <button type="button" class="mode-btn" :class="{ active: cart.state.mode === 'b2c' }" @click="cart.setMode('b2c')">
                            খুচরা (B2C)
                        </button>
                        <button type="button" class="mode-btn b2b" :class="{ active: cart.state.mode === 'b2b' }" @click="cart.setMode('b2b')">
                            পাইকারি (B2B)
                        </button>
                    </div>
                    <div style="position: relative;">
                        <Search :size="15" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ink-subtle);" />
                        <input
                            v-model="search"
                            type="text"
                            class="input"
                            style="padding-left: 35px; min-width: 220px;"
                            placeholder="সস, জেল বা ড্রিংকস খুঁজুন…"
                        />
                    </div>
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
                <span class="subtle" style="font-size: 13px;">{{ filtered.length }} টি পণ্য</span>
            </div>

            <div v-if="!filtered.length" class="empty-state">কোনো প্রোডাক্ট পাওয়া যায়নি।</div>
            <div v-else class="products-grid">
                <ProductCard v-for="product in filtered" :key="product.id" :product="product" />
            </div>
        </div>
    </section>
</template>
