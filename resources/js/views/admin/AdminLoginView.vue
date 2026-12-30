<script setup>
import { ref } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { ArrowLeft, LogIn } from 'lucide-vue-next';
import { useAuth } from '@/stores/auth';
import { useToast } from '@/stores/toast';

const router = useRouter();
const route = useRoute();
const auth = useAuth();
const toast = useToast();

const email = ref('');
const password = ref('');
const error = ref('');
const loading = ref(false);

async function submitLogin() {
    error.value = '';
    loading.value = true;
    try {
        await auth.login(email.value, password.value);
        toast.success('অ্যাডমিন প্যানেলে স্বাগতম।');
        router.push(route.query.redirect || '/admin');
    } catch (err) {
        error.value = err.response?.data?.message || err.response?.data?.errors?.email?.[0] || 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।';
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="auth-page">
        <aside class="auth-editorial">
            <router-link to="/" style="display: inline-flex; align-items: center; gap: 12px;">
                <img src="/images/joy/joy-logo.jpg" alt="JOY Logo" style="height: 46px; border-radius: 6px; background: #fff; padding: 3px;" />
                <span style="font-size: 19px; font-weight: 800; color: #fff;">JOY Food &amp; Beverage</span>
            </router-link>

            <div>
                <h1 style="margin-top: 0;">স্টোর ম্যানেজমেন্ট প্যানেল</h1>
                <p style="color: rgba(255,250,242,0.72); margin-top: 12px; max-width: 40ch;">
                    প্রোডাক্টের ওজন ও দাম, অর্ডার ভেরিফিকেশন, ব্যানার, YouTube ভিডিও এবং পেমেন্ট নম্বর এখান থেকেই পরিচালনা করুন।
                </p>
            </div>

            <div style="font-size: 12.5px; color: rgba(255,250,242,0.5);">
                লাবনী ফুড এন্ড কনজুমার প্রোডাক্টস · নারায়ণগঞ্জ
            </div>
        </aside>

        <main class="auth-form-pane">
            <div class="auth-card">
                <router-link to="/" class="btn btn-ghost btn-sm" style="margin-bottom: 14px; padding-left: 0;">
                    <ArrowLeft :size="14" /> স্টোরে ফিরে যান
                </router-link>
                <h2 style="font-size: 22px; font-weight: 800; margin-bottom: 4px;">অ্যাডমিন লগইন</h2>
                <p class="muted" style="font-size: 13.5px; margin-bottom: 20px;">প্রবেশ করতে আপনার ইমেইল ও পাসওয়ার্ড দিন।</p>

                <div v-if="error" class="badge badge-red" style="width: 100%; padding: 9px 12px; margin-bottom: 14px;">{{ error }}</div>

                <form class="form-stack" @submit.prevent="submitLogin">
                    <div class="field">
                        <label for="login-email">ইমেইল</label>
                        <input id="login-email" v-model="email" type="email" class="input" placeholder="labonifood2014@gmail.com" required />
                    </div>
                    <div class="field">
                        <label for="login-password">পাসওয়ার্ড</label>
                        <input id="login-password" v-model="password" type="password" class="input" placeholder="••••••••" required />
                    </div>
                    <button type="submit" class="btn btn-primary" :disabled="loading" style="width: 100%;">
                        <LogIn :size="15" />
                        <span>{{ loading ? 'প্রবেশ হচ্ছে…' : 'সাইন ইন করুন' }}</span>
                    </button>
                </form>

                <div class="auth-demo-note">
                    <strong>লোকাল টেস্ট অ্যাকাউন্ট</strong>
                    <span>Email: <code class="mono">labonifood2014@gmail.com</code></span>
                    <span>Password: <code class="mono">password123</code></span>
                </div>
            </div>
        </main>
    </div>
</template>
