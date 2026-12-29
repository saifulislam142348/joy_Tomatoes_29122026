<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    LayoutDashboard,
    ShoppingBag,
    Package,
    Image,
    Youtube,
    Tag,
    CreditCard,
    FileText,
    Building2,
    Inbox,
    Settings,
    ExternalLink,
    LogOut,
    Menu,
    X,
} from 'lucide-vue-next';
import { useAuth } from '@/stores/auth';
import { useToast } from '@/stores/toast';

const route = useRoute();
const router = useRouter();
const auth = useAuth();
const toast = useToast();
const sidebarOpen = ref(false);

const pageTitle = computed(() => ({
    'admin-dashboard': 'ড্যাশবোর্ড ওভারভিউ',
    'admin-orders': 'অর্ডার ও পেমেন্ট ভেরিফিকেশন',
    'admin-products': 'প্রোডাক্ট ও ডাইনামিক ওজন',
    'admin-banners': 'অ্যানিমেটেড ব্যানার (Hero)',
    'admin-videos': 'YouTube প্রোডাক্ট ভিডিও',
    'admin-coupons': 'অফার ও কুপন কোড',
    'admin-payments': 'ডুয়াল পেমেন্ট সেটআপ',
    'admin-blogs': 'রেসিপি ও ব্লগ',
    'admin-wholesale': 'পাইকারি / B2B আবেদন',
    'admin-messages': 'কন্টাক্ট ইনবক্স',
    'admin-settings': 'সাইট সেটিংস ও ঠিকানা',
}[route.name] || 'JOY Admin'));

async function handleLogout() {
    await auth.logout();
    toast.success('সাইন আউট হয়েছে।');
    router.push({ name: 'admin-login' });
}
</script>

<template>
    <div class="admin-shell">
        <aside class="admin-sidebar" :class="{ open: sidebarOpen }">
            <div class="admin-brand">
                <img src="/images/joy/joy-logo.jpg" alt="JOY" style="height: 36px; border-radius: 6px;" />
                <div>
                    <div style="font-weight: 800; color: var(--joy-red); line-height: 1;">JOY Admin</div>
                    <div style="font-size: 10.5px; color: var(--ink-subtle);">B2C &amp; B2B Console</div>
                </div>
                <button type="button" class="btn btn-ghost btn-icon mobile-menu-btn" style="margin-left: auto;" @click="sidebarOpen = false">
                    <X :size="18" />
                </button>
            </div>

            <nav class="admin-nav" @click="sidebarOpen = false">
                <router-link to="/admin" class="admin-nav-link" exact-active-class="active"><LayoutDashboard :size="16" /> ওভারভিউ</router-link>
                <router-link to="/admin/orders" class="admin-nav-link" active-class="active"><ShoppingBag :size="16" /> অর্ডার ও পেমেন্ট</router-link>
                <router-link to="/admin/products" class="admin-nav-link" active-class="active"><Package :size="16" /> প্রোডাক্ট ও ওজন</router-link>
                <router-link to="/admin/banners" class="admin-nav-link" active-class="active"><Image :size="16" /> ব্যানার স্লাইডার</router-link>
                <router-link to="/admin/videos" class="admin-nav-link" active-class="active"><Youtube :size="16" /> YouTube ভিডিও</router-link>
                <router-link to="/admin/coupons" class="admin-nav-link" active-class="active"><Tag :size="16" /> অফার / কুপন</router-link>
                <router-link to="/admin/payments" class="admin-nav-link" active-class="active"><CreditCard :size="16" /> পেমেন্ট মেথড</router-link>
                <router-link to="/admin/blogs" class="admin-nav-link" active-class="active"><FileText :size="16" /> ব্লগ ও রেসিপি</router-link>
                <router-link to="/admin/wholesale" class="admin-nav-link" active-class="active"><Building2 :size="16" /> B2B আবেদন</router-link>
                <router-link to="/admin/messages" class="admin-nav-link" active-class="active"><Inbox :size="16" /> মেসেজ ইনবক্স</router-link>
                <router-link to="/admin/settings" class="admin-nav-link" active-class="active"><Settings :size="16" /> সাইট সেটিংস</router-link>
            </nav>

            <div class="admin-sidebar-footer">
                <router-link to="/" target="_blank" class="admin-nav-link"><ExternalLink :size="15" /> লাইভ স্টোর দেখুন</router-link>
                <button type="button" class="admin-nav-link" style="border: none; background: transparent; cursor: pointer; width: 100%;" @click="handleLogout">
                    <LogOut :size="15" /> সাইন আউট
                </button>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <button type="button" class="btn btn-outline btn-icon mobile-menu-btn" @click="sidebarOpen = true"><Menu :size="18" /></button>
                    <h1 style="font-size: 20px; font-weight: 800;">{{ pageTitle }}</h1>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span class="mono subtle" style="font-size: 12px;">{{ auth.state.user?.email }}</span>
                    <router-link to="/" class="btn btn-outline btn-sm">স্টোরফ্রন্ট</router-link>
                </div>
            </header>

            <main class="admin-content">
                <router-view />
            </main>
        </div>
    </div>
</template>
