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
            <div class="section-head">
                <div>
                    <span class="section-eyebrow">{{ cart.state.mode === 'b2b' ? 'পাইকারি (B2B)' : 'খুচরা (B2C)' }} ক্যাটালগ</span>
                    <h1 class="section-title">সকল JOY প্রোডাক্টস</h1>
                </div>

                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <div style="position: relative;">
                        <Search :size="16" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--ink-subtle);" />
                        <input
                            v-model="search"
                            type="text"
                            class="input"
                            style="padding-left: 36px; min-width: 240px;"
                            placeholder="প্রোডাক্ট খুঁজুন…"
                        />
                    </div>
                </div>
            </div>

            <div class="filter-tabs" style="margin-bottom: 28px;">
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

            <div v-if="!filtered.length" class="empty-state">কোনো প্রোডাক্ট পাওয়া যায়নি।</div>
            <div v-else class="products-grid">
                <ProductCard v-for="product in filtered" :key="product.id" :product="product" />
            </div>
        </div>
    </section>
</template>
