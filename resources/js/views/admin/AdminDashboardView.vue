<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';
import { useStore } from '@/stores/store';

const store = useStore();
const stats = ref({});
const recentOrders = ref([]);
const recentInquiries = ref([]);
const env = ref({});
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data.stats || {};
        recentOrders.value = data.recent_orders || [];
        recentInquiries.value = data.recent_inquiries || [];
        env.value = data.environment || {};
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div>
        <div v-if="!loading" class="env-strip">
            <div class="env-chip">PHP <strong>{{ env.php }}</strong></div>
            <div class="env-chip">Laravel <strong>{{ env.laravel }}</strong></div>
            <div class="env-chip">DB <strong>{{ env.database_driver }} ({{ env.database_name }})</strong></div>
            <div v-if="env.mysql_version" class="env-chip">MySQL <strong>{{ env.mysql_version }}</strong></div>
        </div>

        <div class="admin-kpi-grid">
            <div class="kpi-card">
                <span class="kpi-label">মোট বিক্রি (B2C + B2B)</span>
                <span class="kpi-value" style="color: var(--joy-red);">{{ store.formatPrice(stats.total_sales || 0) }}</span>
                <span class="kpi-meta">{{ stats.total_orders || 0 }} টি অর্ডার ({{ stats.b2b_orders || 0 }} B2B)</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">ভেরিফিকেশন পেন্ডিং</span>
                <span class="kpi-value" style="color: #9a5508;">{{ stats.pending_verifications || 0 }}</span>
                <span class="kpi-meta">bKash / Nagad / Rocket TrxID</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">মোট প্রোডাক্ট ও ভিডিও</span>
                <span class="kpi-value">{{ stats.total_products || 0 }} / {{ stats.active_videos || 0 }}</span>
                <span class="kpi-meta">{{ stats.active_banners || 0 }} ব্যানার · {{ stats.active_coupons || 0 }} কুপন</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">নতুন B2B / ইনকোয়ারি</span>
                <span class="kpi-value">{{ (stats.pending_wholesale || 0) + (stats.unread_messages || 0) }}</span>
                <span class="kpi-meta">{{ stats.pending_wholesale || 0 }} ডিলার · {{ stats.unread_messages || 0 }} মেসেজ</span>
            </div>
        </div>

        <div class="admin-two-col">
            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <h3>সাম্প্রতিক অর্ডারসমূহ</h3>
                    <router-link to="/admin/orders" class="btn btn-primary btn-sm">সব অর্ডার</router-link>
                </div>
                <div class="table-wrap">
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
                                        {{ o.payment_status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-panel-card">
                <div class="admin-panel-header">
                    <h3>B2B ডিলার আবেদন</h3>
                    <router-link to="/admin/wholesale" class="btn btn-outline btn-sm">সব দেখুন</router-link>
                </div>
                <div v-if="!recentInquiries.length" class="empty-state">কোনো আবেদন নেই।</div>
                <div v-else style="display: flex; flex-direction: column;">
                    <div v-for="inq in recentInquiries" :key="inq.id" style="padding: 14px 18px; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong>{{ inq.business_name }}</strong>
                            <span class="badge" :class="inq.is_reviewed ? 'badge-green' : 'badge-red'">{{ inq.is_reviewed ? 'Reviewed' : 'New' }}</span>
                        </div>
                        <div class="subtle" style="font-size: 12.5px;">{{ inq.contact_name }} · {{ inq.phone }} · {{ inq.location }}</div>
                        <div class="muted" style="font-size: 13px; margin-top: 4px;">{{ inq.estimated_monthly_qty }}</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</template>
