import { reactive, computed } from 'vue';
import api from '@/services/api';

const STORAGE_KEY = 'joy_cart_items_v1';

const loadInitial = () => {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
    } catch {
        return [];
    }
};

const state = reactive({
    items: loadInitial(),
    mode: localStorage.getItem('joy_order_mode') || 'b2c', // b2c | b2b
    drawerOpen: false,
});

function persist() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state.items));
}

export function useCart() {
    const itemCount = computed(() => state.items.reduce((sum, item) => sum + item.quantity, 0));

    function getUnitPrice(item) {
        if (state.mode === 'b2b') {
            return Number(item.wholesale_price || item.retail_price);
        }
        return Number(item.sale_price || item.retail_price);
    }

    const subtotal = computed(() =>
        state.items.reduce((sum, item) => sum + getUnitPrice(item) * item.quantity, 0)
    );

    function setMode(nextMode) {
        state.mode = nextMode === 'b2b' ? 'b2b' : 'b2c';
        localStorage.setItem('joy_order_mode', state.mode);
    }

    function addItem(product, variant, qty = 1) {
        const minQty = state.mode === 'b2b' ? (variant.min_wholesale_qty || 1) : 1;
        const addQty = Math.max(qty, minQty);
        const existing = state.items.find((i) => i.variant_id === variant.id);

        if (existing) {
            existing.quantity += qty;
        } else {
            state.items.push({
                product_id: product.id,
                product_slug: product.slug,
                product_name: product.name,
                image_url: product.image_url,
                variant_id: variant.id,
                weight_label: variant.weight_label,
                retail_price: Number(variant.retail_price),
                sale_price: variant.sale_price ? Number(variant.sale_price) : null,
                wholesale_price: Number(variant.wholesale_price),
                min_wholesale_qty: Number(variant.min_wholesale_qty || 1),
                quantity: addQty,
            });
        }
        persist();
        state.drawerOpen = true;
    }

    function updateQty(variantId, qty) {
        const idx = state.items.findIndex((i) => i.variant_id === variantId);
        if (idx === -1) return;
        const parsed = parseInt(qty, 10);
        if (!parsed || parsed <= 0) {
            state.items.splice(idx, 1);
        } else {
            state.items[idx].quantity = parsed;
        }
        persist();
    }

    function removeItem(variantId) {
        state.items = state.items.filter((i) => i.variant_id !== variantId);
        persist();
    }

    function clearCart() {
        state.items = [];
        persist();
    }

    return {
        state,
        itemCount,
        subtotal,
        getUnitPrice,
        setMode,
        addItem,
        updateQty,
        removeItem,
        clearCart,
    };
}
