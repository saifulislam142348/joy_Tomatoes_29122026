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

const email = ref('admin@joystudio.dev');
const password = ref('password123');
const error = ref('');
const loading = ref(false);

async function submitLogin() {
    error.value = '';
    loading.value = true;
    try {
        await auth.login(email.value, password.value);
        toast.success('স্বাগতম JOY Admin Panel-এ!');
        router.push(route.query.redirect || '/admin');
    } catch (err) {
        error.value = err.response?.data?.message || err.response?.data?.errors?.email?.[0] || 'লগইন সফল হয়নি।';
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class="auth-page">
        <aside class="auth-editorial">
            <router-link to="/" style="display: inline-flex; align-items: center; gap: 12px;">
                <img src="/images/joy/joy-logo.jpg" alt="JOY Logo" style="height: 48px; border-radius: 8px; background: #fff; padding: 3px;" />
                <span style="font-size: 20px; font-weight: 800; color: #fff;">JOY Food &amp; Beverage</span>
            </router-link>

            <div>
                <span class="badge badge-gold">Admin Console</span>
                <h1>B2C &amp; B2B স্টোর এক জায়গা থেকে পরিচালনা করুন।</h1>
                <p style="color: rgba(255,255,255,0.72); margin-top: 14px; max-width: 44ch;">
                    প্রোডাক্টের ডাইনামিক ওজন ও দাম, ৩টি অ্যানিমেটেড ব্যানার, YouTube ভিডিও, কুপন অফার, এবং API ও পার্সোনাল বিকাশ/নগদ/রকেট পেমেন্ট ভেরিফিকেশন।
                </p>
            </div>

            <div class="mono" style="font-size: 12px; color: rgba(255,255,255,0.5);">
                PHP 8.4 · Laravel 13 · Vue 3 · MySQL 8
            </div>
        </aside>

        <main class="auth-form-pane">
            <div class="auth-card">
                <router-link to="/" class="btn btn-ghost btn-sm" style="margin-bottom: 14px; padding-left: 0;">
                    <ArrowLeft :size="14" /> স্টোরফ্রন্টে ফিরুন
                </router-link>
                <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 4px;">Admin Sign In</h2>
                <p class="muted" style="font-size: 14px; margin-bottom: 20px;">আপনার অ্যাডমিন অ্যাকাউন্ট দিয়ে লগইন করুন।</p>

                <div v-if="error" class="badge badge-red" style="width: 100%; padding: 10px; margin-bottom: 14px;">{{ error }}</div>

                <form class="form-stack" @submit.prevent="submitLogin">
                    <div class="field">
                        <label for="login-email">Email</label>
                        <input id="login-email" v-model="email" type="email" class="input" required />
                    </div>
                    <div class="field">
                        <label for="login-password">Password</label>
                        <input id="login-password" v-model="password" type="password" class="input" required />
                    </div>
                    <button type="submit" class="btn btn-primary" :disabled="loading" style="width: 100%;">
                        <LogIn :size="15" />
                        <span>{{ loading ? 'লগইন হচ্ছে…' : 'ড্যাশবোর্ডে প্রবেশ করুন' }}</span>
                    </button>
                </form>

                <div class="auth-demo-note">
                    <strong>ডেমো অ্যাডমিন লগইন</strong>
                    <span>Email: <code class="mono">admin@joystudio.dev</code></span>
                    <span>Password: <code class="mono">password123</code></span>
                </div>
            </div>
        </main>
    </div>
</template>
