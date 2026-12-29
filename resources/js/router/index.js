import { createRouter, createWebHistory } from 'vue-router';
import { useAuth } from '@/stores/auth';

import StoreLayout from '@/components/StoreLayout.vue';
import StoreHomeView from '@/views/store/StoreHomeView.vue';
import CatalogView from '@/views/store/CatalogView.vue';
import ProductDetailView from '@/views/store/ProductDetailView.vue';
import WholesaleView from '@/views/store/WholesaleView.vue';
import CheckoutView from '@/views/store/CheckoutView.vue';
import BlogView from '@/views/store/BlogView.vue';
import BlogDetailView from '@/views/store/BlogDetailView.vue';
import AboutView from '@/views/store/AboutView.vue';
import ContactView from '@/views/store/ContactView.vue';

import AdminLoginView from '@/views/admin/AdminLoginView.vue';
import AdminLayout from '@/views/admin/AdminLayout.vue';
import AdminDashboardView from '@/views/admin/AdminDashboardView.vue';
import AdminBannersView from '@/views/admin/AdminBannersView.vue';
import AdminProductsView from '@/views/admin/AdminProductsView.vue';
import AdminVideosView from '@/views/admin/AdminVideosView.vue';
import AdminOrdersView from '@/views/admin/AdminOrdersView.vue';
import AdminCouponsView from '@/views/admin/AdminCouponsView.vue';
import AdminPaymentsView from '@/views/admin/AdminPaymentsView.vue';
import AdminBlogsView from '@/views/admin/AdminBlogsView.vue';
import AdminWholesaleView from '@/views/admin/AdminWholesaleView.vue';
import AdminMessagesView from '@/views/admin/AdminMessagesView.vue';
import AdminSettingsView from '@/views/admin/AdminSettingsView.vue';

const routes = [
    {
        path: '/',
        component: StoreLayout,
        children: [
            { path: '', name: 'home', component: StoreHomeView, meta: { title: 'JOY Food & Beverage — সস এর Boss' } },
            { path: 'products', name: 'products', component: CatalogView, meta: { title: 'প্রোডাক্টস — JOY Food & Beverage' } },
            { path: 'products/:slug', name: 'product-detail', component: ProductDetailView, meta: { title: 'প্রোডাক্ট ডিটেইল — JOY' } },
            { path: 'wholesale', name: 'wholesale', component: WholesaleView, meta: { title: 'পাইকারি ও ডিলার (B2B) — JOY' } },
            { path: 'checkout', name: 'checkout', component: CheckoutView, meta: { title: 'চেকআউট — JOY Food & Beverage' } },
            { path: 'blog', name: 'blog', component: BlogView, meta: { title: 'রেসিপি ও ব্লগ — JOY' } },
            { path: 'blog/:slug', name: 'blog-detail', component: BlogDetailView, meta: { title: 'ব্লগ — JOY' } },
            { path: 'about', name: 'about', component: AboutView, meta: { title: 'আমাদের সম্পর্কে — JOY' } },
            { path: 'contact', name: 'contact', component: ContactView, meta: { title: 'যোগাযোগ — JOY' } },
        ],
    },
    {
        path: '/admin/login',
        name: 'admin-login',
        component: AdminLoginView,
        meta: { title: 'Admin Sign In — JOY Food & Beverage', guestOnly: true },
    },
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAuth: true },
        children: [
            { path: '', name: 'admin-dashboard', component: AdminDashboardView, meta: { title: 'Dashboard — JOY Admin' } },
            { path: 'orders', name: 'admin-orders', component: AdminOrdersView, meta: { title: 'Orders — JOY Admin' } },
            { path: 'products', name: 'admin-products', component: AdminProductsView, meta: { title: 'Products — JOY Admin' } },
            { path: 'banners', name: 'admin-banners', component: AdminBannersView, meta: { title: 'Banners — JOY Admin' } },
            { path: 'videos', name: 'admin-videos', component: AdminVideosView, meta: { title: 'Videos — JOY Admin' } },
            { path: 'coupons', name: 'admin-coupons', component: AdminCouponsView, meta: { title: 'Coupons — JOY Admin' } },
            { path: 'payments', name: 'admin-payments', component: AdminPaymentsView, meta: { title: 'Payments — JOY Admin' } },
            { path: 'blogs', name: 'admin-blogs', component: AdminBlogsView, meta: { title: 'Blog — JOY Admin' } },
            { path: 'wholesale', name: 'admin-wholesale', component: AdminWholesaleView, meta: { title: 'B2B Inquiries — JOY Admin' } },
            { path: 'messages', name: 'admin-messages', component: AdminMessagesView, meta: { title: 'Messages — JOY Admin' } },
            { path: 'settings', name: 'admin-settings', component: AdminSettingsView, meta: { title: 'Settings — JOY Admin' } },
        ],
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, _from, savedPosition) {
        if (savedPosition) return savedPosition;
        if (to.hash) return { el: to.hash, behavior: 'smooth' };
        return { top: 0 };
    },
});

router.beforeEach(async (to) => {
    const auth = useAuth();
    if (!auth.state.checked && auth.state.token) {
        await auth.fetchMe();
    }
    if (to.meta.title) {
        document.title = to.meta.title;
    }
    if (to.matched.some((r) => r.meta.requiresAuth) && !auth.isAuthenticated.value) {
        return { name: 'admin-login', query: { redirect: to.fullPath } };
    }
    if (to.meta.guestOnly && auth.isAuthenticated.value) {
        return { name: 'admin-dashboard' };
    }
    return true;
});

export default router;
