<script setup>
import { ref, onMounted } from 'vue';
import { Plus, ShoppingBag, Tag } from 'lucide-vue-next';
import api from '@/services/api';
import { useStore } from '@/stores/store';

const store = useStore();
const stats = ref({});
const recentOrders = ref([]);
const recentInquiries = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data.stats || {};
        recentOrders.value = data.recent_orders || [];
        recentInquiries.value = data.recent_inquiries || [];
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <div class="quick-actions-row">
            <router-link to="/admin/orders" class="btn btn-primary btn-sm">
                <ShoppingBag :size="14" /> অর্ডার ও TrxID দেখুন
            </router-link>
            <router-link to="/admin/products" class="btn btn-dark btn-sm">
                <Plus :size="14" /> নতুন প্রোডাক্ট যোগ
            </router-link>
            <router-link to="/admin/coupons" class="btn btn-outline btn-sm">
                <Tag :size="14" /> কুপন ম্যানেজ
            </router-link>
        </div>

        <div class="admin-kpi-grid">
            <div class="kpi-card">
                <span class="kpi-label">মোট বিক্রি (খুচরা + পাইকারি)</span>
                <span class="kpi-value" style="color: var(--joy-red);">{{ store.formatPrice(stats.total_sales || 0) }}</span>
                <span class="kpi-meta">{{ stats.total_orders || 0 }} টি অর্ডার ({{ stats.b2b_orders || 0 }} টি B2B)</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">পেমেন্ট ভেরিফিকেশন বাকি</span>
                <span class="kpi-value" style="color: #8c4d04;">{{ stats.pending_verifications || 0 }}</span>
                <span class="kpi-meta">বিকাশ / নগদ / রকেট TrxID</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">সক্রিয় প্রোডাক্ট</span>
                <span class="kpi-value">{{ stats.total_products || 0 }}</span>
                <span class="kpi-meta">{{ stats.active_banners || 0 }} ব্যানার · {{ stats.active_videos || 0 }} ভিডিও</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">নতুন ডিলার আবেদন ও মেসেজ</span>
                <span class="kpi-value">{{ (stats.pending_wholesale || 0) + (stats.unread_messages || 0) }}</span>
                <span class="kpi-meta">{{ stats.pending_wholesale || 0 }} ডিলার · {{ stats.unread_messages || 0 }} ইনবক্স</span>
            </div>
        </div>

        <div class="admin-two-col">
            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <h3>সাম্প্রতিক অর্ডারসমূহ</h3>
                    <router-link to="/admin/orders" class="btn btn-outline btn-sm">সব দেখুন</router-link>
                </div>
                <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
                <div v-else class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr><th>অর্ডার</th><th>ধরন</th><th>মোট</th><th>পেমেন্ট</th></tr>
                        </thead>
                        <tbody>
                            <tr v-for="o in recentOrders" :key="o.id">
                                <td>
                                    <div class="mono" style="font-weight: 700;">{{ o.order_number }}</div>
                                    <div class="subtle" style="font-size: 12px;">{{ o.customer_name }}</div>
                                </td>
                                <td><span class="badge" :class="o.order_type === 'b2b' ? 'badge-gold' : 'badge-neutral'">{{ o.order_type.toUpperCase() }}</span></td>
                                <td><strong>{{ store.formatPrice(o.total) }}</strong></td>
                                <td>
                                    <span class="badge" :class="o.payment_status === 'paid' ? 'badge-green' : 'badge-amber'">
                                        {{ o.payment_status === 'awaiting_verification' ? 'যাচাই বাকি' : o.payment_status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <h3>সাম্প্রতিক B2B ডিলার আবেদন</h3>
                    <router-link to="/admin/wholesale" class="btn btn-outline btn-sm">সব দেখুন</router-link>
                </div>
                <div v-if="!recentInquiries.length" class="empty-state">কোনো আবেদন নেই।</div>
                <div v-else style="display: flex; flex-direction: column;">
                    <div v-for="inq in recentInquiries" :key="inq.id" style="padding: 14px 18px; border-bottom: 1px solid var(--line);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong>{{ inq.business_name }}</strong>
                            <span class="badge" :class="inq.is_reviewed ? 'badge-green' : 'badge-red'">{{ inq.is_reviewed ? 'দেখা হয়েছে' : 'নতুন' }}</span>
                        </div>
                        <div class="subtle" style="font-size: 12.5px;">{{ inq.contact_name }} · {{ inq.phone }}</div>
                        <div class="muted" style="font-size: 13px; margin-top: 3px;">{{ inq.location }} · {{ inq.estimated_monthly_qty }}</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
