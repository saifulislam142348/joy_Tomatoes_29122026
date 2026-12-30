<script setup>
import { ref, onMounted } from 'vue';
import { Building2, Send, CheckCircle2 } from 'lucide-vue-next';
import api from '@/services/api';
import { useStore } from '@/stores/store';
import { useCart } from '@/stores/cart';
import { useToast } from '@/stores/toast';
import ProductCard from '@/components/ProductCard.vue';

const store = useStore();
const cart = useCart();
const toast = useToast();

const form = ref({
    business_name: '',
    contact_name: '',
    phone: '',
    email: '',
    location: '',
    estimated_monthly_qty: '',
    products_interest: 'জয় হট টমেটো সস ও চিলি সস (৪.৫ কেজি জার)',
    message: '',
});
const submitting = ref(false);
const submitted = ref(false);

async function submitInquiry() {
    submitting.value = true;
    submitted.value = false;
    try {
        const { data } = await api.post('/store/wholesale-inquiry', form.value);
        submitted.value = true;
        toast.success(data.message);
        form.value = {
            business_name: '',
            contact_name: '',
            phone: '',
            email: '',
            location: '',
            estimated_monthly_qty: '',
            products_interest: '',
            message: '',
        };
    } catch (err) {
        toast.error(err.response?.data?.message || 'আবেদন জমা দেওয়া যায়নি।');
    } finally {
        submitting.value = false;
    }
}

onMounted(() => {
    cart.setMode('b2b');
});
</script>

<template>
    <div>
        <section style="background: var(--ink); color: #fff; padding: 56px 0; border-bottom: 4px solid var(--joy-gold);">
            <div class="container">
                <span class="badge badge-gold" style="margin-bottom: 14px;">
                    <Building2 :size="14" /> B2B পাইকারি ও ডিলার প্রোগ্রাম
                </span>
                <h1 style="color: #fff; font-size: clamp(2rem, 3.6vw, 2.9rem); font-weight: 800; max-width: 22ch;">
                    রেস্টুরেন্ট, সুপারশপ ও ডিলারদের জন্য সরাসরি ফ্যাক্টরি রেট
                </h1>
                <p style="color: rgba(255,255,255,0.8); max-width: 58ch; margin-top: 12px; font-size: 16px;">
                    সকল প্রোডাক্টে এখন স্বয়ংক্রিয়ভাবে পাইকারি (B2B) রেট চালু আছে। সরাসরি কার্টন অর্ডার করুন অথবা নিচের ডিলার ইনকোয়ারি ফর্মে যোগাযোগ করুন।
                </p>
                <div style="margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="#inquiry" class="btn btn-gold">ডিলার / কোটেশন আবেদন</a>
                    <button type="button" class="btn btn-outline-light" @click="store.openOffers()">B2B কুপন কোড (BOSSB2B)</button>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span style="display:block;font-size:12.5px;font-weight:700;color:var(--joy-red);margin-bottom:4px;">B2B পাইকারি প্রাইসিং</span>
                        <h2 class="section-title">কার্টন ও জার রেটে অর্ডার করুন</h2>
                    </div>
                </div>
                <div class="products-grid">
                    <ProductCard
                        v-for="product in store.state.products"
                        :key="product.id"
                        :product="product"
                    />
                </div>
            </div>
        </section>

        <section id="inquiry" class="section section-alt">
            <div class="container" style="max-width: 780px;">
                <div class="card-panel">
                    <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 6px;">পাইকারি / ডিস্ট্রিবিউটর ইনকোয়ারি ফর্ম</h2>
                    <p class="muted" style="margin-bottom: 20px;">বাল্ক অর্ডার, মাসিক সাপ্লাই চুক্তি বা জেলা ডিলারশিপের জন্য তথ্য দিন।</p>

                    <div v-if="submitted" class="badge badge-green" style="padding: 10px 14px; margin-bottom: 16px;">
                        <CheckCircle2 :size="16" /> আপনার আবেদন জমা হয়েছে! আমাদের B2B টিম শীঘ্রই কল করবে।
                    </div>

                    <form class="form-stack" @submit.prevent="submitInquiry">
                        <div class="form-row">
                            <div class="field">
                                <label for="w-biz">প্রতিষ্ঠান / রেস্টুরেন্টের নাম *</label>
                                <input id="w-biz" v-model="form.business_name" type="text" class="input" required />
                            </div>
                            <div class="field">
                                <label for="w-contact">যোগাযোগকারীর নাম *</label>
                                <input id="w-contact" v-model="form.contact_name" type="text" class="input" required />
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="w-phone">মোবাইল নম্বর *</label>
                                <input id="w-phone" v-model="form.phone" type="tel" class="input" required />
                            </div>
                            <div class="field">
                                <label for="w-email">ইমেইল</label>
                                <input id="w-email" v-model="form.email" type="email" class="input" />
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="w-loc">এলাকা / জেলা</label>
                                <input id="w-loc" v-model="form.location" type="text" class="input" placeholder="যেমন: মিরপুর, ঢাকা" />
                            </div>
                            <div class="field">
                                <label for="w-qty">আনুমানিক মাসিক চাহিদা</label>
                                <input id="w-qty" v-model="form.estimated_monthly_qty" type="text" class="input" placeholder="যেমন: ২০ কার্টন" />
                            </div>
                        </div>

                        <div class="field">
                            <label for="w-prod">আগ্রহী প্রোডাক্টসমূহ</label>
                            <input id="w-prod" v-model="form.products_interest" type="text" class="input" />
                        </div>

                        <div class="field">
                            <label for="w-msg">বিস্তারিত বার্তা</label>
                            <textarea id="w-msg" v-model="form.message" class="textarea"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" :disabled="submitting" style="width: fit-content;">
                            <Send :size="15" />
                            {{ submitting ? 'পাঠানো হচ্ছে…' : 'B2B আবেদন পাঠান' }}
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</template>
