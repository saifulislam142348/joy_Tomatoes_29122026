<script setup>
import { ref, computed } from 'vue';
import { ShoppingCart } from 'lucide-vue-next';
import { useCart } from '@/stores/cart';
import { useStore } from '@/stores/store';
import { useToast } from '@/stores/toast';

const props = defineProps({
    product: { type: Object, required: true },
});

const cart = useCart();
const store = useStore();
const toast = useToast();

const defaultVariant = computed(() => {
    const list = props.product.variants || [];
    return list.find((v) => v.is_default) || list[0] || null;
});

const selectedVariantId = ref(defaultVariant.value?.id || null);

const selectedVariant = computed(() => {
    const list = props.product.variants || [];
    return list.find((v) => v.id === selectedVariantId.value) || defaultVariant.value;
});

const displayPrice = computed(() => {
    const v = selectedVariant.value;
    if (!v) return 0;
    if (cart.state.mode === 'b2b') return Number(v.wholesale_price);
    return Number(v.sale_price || v.retail_price);
});

function handleAdd() {
    if (!selectedVariant.value) return;
    cart.addItem(props.product, selectedVariant.value, 1);
    toast.success(`${props.product.name} (${selectedVariant.value.weight_label}) কার্টে যোগ হয়েছে!`);
}
</script>

<template>
    <article class="product-card">
        <router-link :to="`/products/${product.slug}`" class="product-media">
            <img :src="product.image_url || '/images/joy/product-hot-tomato-sauce.jpg'" :alt="product.name" />
            <div class="product-badges">
                <span v-if="product.bsti_code" class="badge badge-green">BSTI · {{ product.bsti_code }}</span>
                <span v-if="cart.state.mode === 'b2b'" class="badge badge-gold">পাইকারি রেট</span>
                <span v-else-if="selectedVariant?.sale_price" class="badge badge-red">অফার</span>
            </div>
        </router-link>

        <div class="product-body">
            <span class="product-cat">{{ product.category?.name }}</span>
            <router-link :to="`/products/${product.slug}`" class="product-name">{{ product.name }}</router-link>
            <p class="product-desc">{{ product.short_description }}</p>

            <!-- Dynamic Weight Variant Selector -->
            <div v-if="product.variants?.length" class="variant-pills">
                <button
                    v-for="variant in product.variants"
                    :key="variant.id"
                    type="button"
                    class="variant-pill"
                    :class="{ active: selectedVariant?.id === variant.id }"
                    @click="selectedVariantId = variant.id"
                >
                    {{ variant.weight_label }}
                </button>
            </div>

            <div class="product-price-row">
                <div>
                    <span class="price-main" :class="{ b2b: cart.state.mode === 'b2b' }">
                        {{ store.formatPrice(displayPrice) }}
                    </span>
                    <span
                        v-if="cart.state.mode === 'b2c' && selectedVariant?.sale_price"
                        class="price-strike"
                    >
                        {{ store.formatPrice(selectedVariant.retail_price) }}
                    </span>
                    <div v-if="cart.state.mode === 'b2b' && selectedVariant" class="moq-tag">
                        ন্যূনতম অর্ডার (MOQ): {{ selectedVariant.min_wholesale_qty }} টি
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-sm" @click="handleAdd">
                    <ShoppingCart :size="15" />
                    কার্টে যোগ
                </button>
            </div>
        </div>
    </article>
</template>
