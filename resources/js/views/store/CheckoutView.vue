<script setup>
import { ref, computed, watch } from 'vue';
import { Copy, Check, CheckCircle2, Tag, ShieldCheck } from 'lucide-vue-next';
import api from '@/services/api';
import { useCart } from '@/stores/cart';
import { useStore } from '@/stores/store';
import { useToast } from '@/stores/toast';

const cart = useCart();
const store = useStore();
const toast = useToast();

const form = ref({
    customer_name: '',
    company_name: '',
    phone: '',
    email: '',
    address: '',
    delivery_zone: 'inside',
    notes: '',
    sender_number: '',
    trx_id: '',
});

const selectedMethodCode = ref('bkash_personal');
const couponCode = ref('');
const couponResult = ref(null);
const applyingCoupon = ref(false);
const submitting = ref(false);
const formErrors = ref({});
const placedOrder = ref(null);
const copiedNumber = ref(false);

const activePaymentMethod = computed(() =>
    store.state.paymentMethods.find((pm) => pm.code === selectedMethodCode.value)
    || store.state.paymentMethods[0]
    || null
);

watch(() => store.state.paymentMethods, (list) => {
    if (list.length && !list.some((m) => m.code === selectedMethodCode.value)) {
        selectedMethodCode.value = list[0].code;
    }
}, { immediate: true });

const deliveryCharge = computed(() => {
    const freeMin = Number(store.state.settings.free_delivery_min || 1500);
    if (freeMin > 0 && cart.subtotal.value >= freeMin) return 0;
    return form.value.delivery_zone === 'inside'
        ? Number(store.state.settings.delivery_inside || 70)
        : Number(store.state.settings.delivery_outside || 130);
});

const discountAmount = computed(() => Number(couponResult.value?.discount_amount || 0));
const grandTotal = computed(() => Math.max(0, cart.subtotal.value - discountAmount.value + deliveryCharge.value));

async function applyCoupon() {
    if (!couponCode.value.trim()) return;
    applyingCoupon.value = true;
    try {
        const { data } = await api.post('/store/coupons/validate', {
            code: couponCode.value.trim(),
            subtotal: cart.subtotal.value,
            order_type: cart.state.mode,
        });
        couponResult.value = data;
        toast.success(data.message);
    } catch (err) {
        couponResult.value = null;
        toast.error(err.response?.data?.message || 'কুপন কোডটি কার্যকর নয়।');
    } finally {
        applyingCoupon.value = false;
    }
}

async function copyNumber(num) {
    try {
        await navigator.clipboard.writeText(num);
    } catch {
        // ignore
    }
    copiedNumber.value = true;
    toast.success(`নম্বর ${num} কপি হয়েছে!`);
    setTimeout(() => (copiedNumber.value = false), 2000);
}

async function submitOrder() {
    if (!cart.state.items.length) {
        toast.error('প্রথমে কার্টে প্রোডাক্ট যোগ করুন।');
        return;
    }
    formErrors.value = {};
    submitting.value = true;
    try {
        const { data } = await api.post('/store/orders', {
            order_type: cart.state.mode,
            customer_name: form.value.customer_name,
            company_name: form.value.company_name || null,
            phone: form.value.phone,
            email: form.value.email || null,
            address: form.value.address,
            delivery_zone: form.value.delivery_zone,
            coupon_code: couponResult.value?.coupon?.code || null,
            payment_method_code: activePaymentMethod.value?.code || 'cod',
            sender_number: form.value.sender_number || null,
            trx_id: form.value.trx_id || null,
            notes: form.value.notes || null,
            items: cart.state.items.map((i) => ({
                variant_id: i.variant_id,
                quantity: i.quantity,
            })),
        });
        placedOrder.value = data.order;
        cart.clearCart();
        toast.success('অর্ডার সফলভাবে সম্পন্ন হয়েছে!');
    } catch (err) {
        if (err.response?.status === 422 && err.response?.data?.errors) {
            formErrors.value = err.response.data.errors;
        }
        toast.error(err.response?.data?.message || 'অর্ডার জমা দেওয়া যায়নি।');
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="container">
        <div v-if="placedOrder" style="max-width: 640px; margin: 48px auto; text-align: center;" class="card-panel">
            <CheckCircle2 :size="54" style="color: var(--joy-green); margin: 0 auto 14px;" />
            <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 8px;">অর্ডার কনফার্ম হয়েছে!</h1>
            <p class="muted">আপনার অর্ডার নম্বর: <strong class="mono" style="color: var(--joy-red);">{{ placedOrder.order_number }}</strong></p>
            <div style="margin: 22px 0; padding: 16px; border-radius: 10px; background: var(--bg); border: 1px solid var(--line); text-align: left;">
                <div class="summary-line"><span>অর্ডার ধরন</span><strong>{{ placedOrder.order_type.toUpperCase() }}</strong></div>
                <div class="summary-line"><span>পেমেন্ট মেথড</span><strong>{{ placedOrder.payment_method_name }}</strong></div>
                <div class="summary-line"><span>পেমেন্ট স্ট্যাটাস</span><span class="badge badge-amber">{{ placedOrder.payment_status }}</span></div>
                <div class="summary-line summary-total"><span>মোট প্রদেয়</span><span>{{ store.formatPrice(placedOrder.total) }}</span></div>
            </div>
            <router-link to="/" class="btn btn-primary">হোমে ফিরে যান</router-link>
        </div>

        <template v-else>
            <div style="padding-top: 28px;">
                <span style="display:block;font-size:12.5px;font-weight:700;color:var(--joy-red);margin-bottom:4px;">নিরাপদ চেকআউট</span>
                <h1 class="section-title">অর্ডার সম্পন্ন করুন</h1>
            </div>

            <div v-if="!cart.state.items.length" class="card-panel" style="margin: 24px 0 60px; text-align: center;">
                <p class="muted" style="margin-bottom: 16px;">আপনার কার্টে এখনো কোনো প্রোডাক্ট নেই।</p>
                <router-link to="/products" class="btn btn-primary">প্রোডাক্ট দেখুন</router-link>
            </div>

            <form v-else class="checkout-grid" @submit.prevent="submitOrder">
                <div class="form-stack">
                    <!-- Customer & Delivery Info -->
                    <div class="card-panel form-stack">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h2 style="font-size: 20px;">১. ডেলিভারি তথ্য</h2>
                            <span class="badge" :class="cart.state.mode === 'b2b' ? 'badge-gold' : 'badge-red'">
                                {{ cart.state.mode === 'b2b' ? 'B2B পাইকারি অর্ডার' : 'B2C খুচরা অর্ডার' }}
                            </span>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="c-name">আপনার নাম *</label>
                                <input id="c-name" v-model="form.customer_name" type="text" class="input" required />
                            </div>
                            <div class="field">
                                <label for="c-phone">মোবাইল নম্বর *</label>
                                <input id="c-phone" v-model="form.phone" type="tel" class="input" placeholder="017XXXXXXXX" required />
                            </div>
                        </div>

                        <div v-if="cart.state.mode === 'b2b'" class="field">
                            <label for="c-company">দোকান / রেস্টুরেন্ট / কোম্পানির নাম</label>
                            <input id="c-company" v-model="form.company_name" type="text" class="input" />
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="c-zone">ডেলিভারি এরিয়া</label>
                                <select id="c-zone" v-model="form.delivery_zone" class="select">
                                    <option value="inside">ঢাকা / নারায়ণগঞ্জ ভেতরে (৳{{ store.state.settings.delivery_inside || 70 }})</option>
                                    <option value="outside">সারা বাংলাদেশ (ঢাকার বাইরে) (৳{{ store.state.settings.delivery_outside || 130 }})</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="c-email">ইমেইল (ঐচ্ছিক)</label>
                                <input id="c-email" v-model="form.email" type="email" class="input" />
                            </div>
                        </div>

                        <div class="field">
                            <label for="c-addr">সম্পূর্ণ ঠিকানা *</label>
                            <textarea id="c-addr" v-model="form.address" class="textarea" style="min-height: 76px;" required></textarea>
                        </div>
                    </div>

                    <!-- Dual Payment System -->
                    <div class="card-panel">
                        <h2 style="font-size: 20px; margin-bottom: 4px;">২. পেমেন্ট মেথড নির্বাচন করুন</h2>
                        <p class="subtle" style="font-size: 13px; margin-bottom: 12px;">
                            পার্সোনাল MFS (bKash / Nagad / Rocket), API গেটওয়ে অথবা Cash on Delivery ব্যবহার করুন।
                        </p>

                        <div class="payment-options">
                            <button
                                v-for="pm in store.state.paymentMethods"
                                :key="pm.code"
                                type="button"
                                class="payment-option"
                                :class="{ active: activePaymentMethod?.code === pm.code }"
                                @click="selectedMethodCode = pm.code"
                            >
                                <span class="payment-dot" :style="{ background: pm.accent_color || '#D11F1F' }"></span>
                                <div>
                                    <div style="font-weight: 700; font-size: 14px;">{{ pm.name }}</div>
                                    <div class="subtle" style="font-size: 11.5px;">
                                        {{ pm.type === 'personal_mfs' ? 'Personal Send Money' : (pm.type === 'api_gateway' ? 'Online API Gateway' : 'পণ্য হাতে পেয়ে পেমেন্ট') }}
                                    </div>
                                </div>
                            </button>
                        </div>

                        <!-- Personal MFS Instruction Box -->
                        <div v-if="activePaymentMethod?.type === 'personal_mfs'" class="mfs-box">
                            <p style="font-size: 13.5px; color: var(--ink);">{{ activePaymentMethod.instructions }}</p>
                            <div class="copy-number-row">
                                <div>
                                    <span class="subtle" style="font-size: 12px;">{{ activePaymentMethod.name }} ({{ activePaymentMethod.account_type || 'Personal' }})</span>
                                    <div class="mono" style="font-size: 18px; font-weight: 700; color: var(--joy-red);">
                                        {{ activePaymentMethod.account_number }}
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline btn-sm" @click="copyNumber(activePaymentMethod.account_number)">
                                    <component :is="copiedNumber ? Check : Copy" :size="14" />
                                    কপি
                                </button>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label for="mfs-sender">প্রেরক নম্বর *</label>
                                    <input id="mfs-sender" v-model="form.sender_number" type="text" class="input" placeholder="017XXXXXXXX" required />
                                    <span v-if="formErrors.sender_number" class="field-error">{{ formErrors.sender_number[0] }}</span>
                                </div>
                                <div class="field">
                                    <label for="mfs-trx">Transaction ID (TrxID) *</label>
                                    <input id="mfs-trx" v-model="form.trx_id" type="text" class="input" placeholder="যেমন: BK9A28X7Q1" required />
                                    <span v-if="formErrors.trx_id" class="field-error">{{ formErrors.trx_id[0] }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- API Gateway Box -->
                        <div v-else-if="activePaymentMethod?.type === 'api_gateway'" class="mfs-box" style="border-color: var(--info);">
                            <div style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: var(--info);">
                                <ShieldCheck :size="18" />
                                API Payment Gateway (Sandbox Ready)
                            </div>
                            <p class="muted" style="font-size: 13.5px;">{{ activePaymentMethod.instructions }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <aside class="card-panel form-stack" style="position: sticky; top: 94px;">
                    <h2 style="font-size: 20px;">অর্ডার সামারি</h2>

                    <div style="display: flex; flex-direction: column; gap: 10px; border-bottom: 1px solid var(--line); padding-bottom: 12px;">
                        <div v-for="item in cart.state.items" :key="item.variant_id" style="display: flex; justify-content: space-between; font-size: 14px; gap: 10px;">
                            <div>
                                <div style="font-weight: 600;">{{ item.product_name }}</div>
                                <div class="subtle" style="font-size: 12px;">{{ item.weight_label }} × {{ item.quantity }}</div>
                            </div>
                            <strong>{{ store.formatPrice(cart.getUnitPrice(item) * item.quantity) }}</strong>
                        </div>
                    </div>

                    <!-- Coupon Box -->
                    <div style="display: flex; gap: 8px;">
                        <input v-model="couponCode" type="text" class="input" placeholder="কুপন কোড (JOY10 / BOSSB2B)" style="text-transform: uppercase;" />
                        <button type="button" class="btn btn-dark btn-sm" :disabled="applyingCoupon" @click="applyCoupon">
                            <Tag :size="14" /> প্রয়োগ
                        </button>
                    </div>
                    <button type="button" class="btn btn-ghost btn-sm" style="justify-content: flex-start; padding: 0; color: var(--joy-red);" @click="store.openOffers()">
                        সব সক্রিয় অফার দেখুন →
                    </button>

                    <div>
                        <div class="summary-line"><span>সাবটোটাল</span><span>{{ store.formatPrice(cart.subtotal.value) }}</span></div>
                        <div v-if="discountAmount > 0" class="summary-line" style="color: var(--joy-green);">
                            <span>ডিসকাউন্ট ({{ couponResult?.coupon?.code }})</span>
                            <span>-{{ store.formatPrice(discountAmount) }}</span>
                        </div>
                        <div class="summary-line">
                            <span>ডেলিভারি চার্জ</span>
                            <span>{{ deliveryCharge === 0 ? 'ফ্রি' : store.formatPrice(deliveryCharge) }}</span>
                        </div>
                        <div class="summary-line summary-total">
                            <span>মোট প্রদেয়</span>
                            <span>{{ store.formatPrice(grandTotal) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 46px;" :disabled="submitting">
                        {{ submitting ? 'অর্ডার প্রসেস হচ্ছে…' : 'অর্ডার কনফার্ম করুন' }}
                    </button>
                </aside>
            </form>
        </template>
    </div>
</template>
