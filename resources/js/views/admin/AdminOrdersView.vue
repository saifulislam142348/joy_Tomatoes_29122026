<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '@/services/api';
import { useStore } from '@/stores/store';
import { useToast } from '@/stores/toast';

const store = useStore();
const toast = useToast();
const orders = ref([]);
const loading = ref(true);
const filterType = ref('all');

const filtered = computed(() =>
    filterType.value === 'all' ? orders.value : orders.value.filter((o) => o.order_type === filterType.value)
);

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/orders');
        orders.value = data.data || [];
    } finally {
        loading.value = false;
    }
}

async function updateStatus(order, payload) {
    try {
        const { data } = await api.put(`/admin/orders/${order.id}`, payload);
        Object.assign(order, data.data);
        toast.success('অর্ডার আপডেট হয়েছে।');
    } catch {
        toast.error('আপডেট করা যায়নি।');
    }
}

onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <div>
                <h3>অর্ডার ও পেমেন্ট ভেরিফিকেশন</h3>
                <p class="subtle" style="font-size: 13px;">পার্সোনাল bKash/Nagad/Rocket TrxID চেক করে Paid মার্ক করুন।</p>
            </div>
            <div class="filter-tabs">
                <button type="button" class="filter-tab" :class="{ active: filterType === 'all' }" @click="filterType = 'all'">সব ({{ orders.length }})</button>
                <button type="button" class="filter-tab" :class="{ active: filterType === 'b2c' }" @click="filterType = 'b2c'">B2C খুচরা</button>
                <button type="button" class="filter-tab" :class="{ active: filterType === 'b2b' }" @click="filterType = 'b2b'">B2B পাইকারি</button>
            </div>
        </div>

        <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
        <div v-else class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>অর্ডার নম্বর</th>
                        <th>ক্রেতা ও ঠিকানা</th>
                        <th>আইটেমসমূহ</th>
                        <th>মোট</th>
                        <th>পেমেন্ট ও TrxID</th>
                        <th>পেমেন্ট স্ট্যাটাস</th>
                        <th>অর্ডার স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="order in filtered" :key="order.id">
                        <td>
                            <div class="mono" style="font-weight: 700;">{{ order.order_number }}</div>
                            <span class="badge" :class="order.order_type === 'b2b' ? 'badge-gold' : 'badge-neutral'">{{ order.order_type.toUpperCase() }}</span>
                        </td>
                        <td>
                            <strong>{{ order.customer_name }}</strong>
                            <div v-if="order.company_name" class="subtle" style="font-size: 12px;">{{ order.company_name }}</div>
                            <div class="mono" style="font-size: 12px;">{{ order.phone }}</div>
                            <div class="subtle" style="font-size: 12px; max-width: 180px;">{{ order.address }}</div>
                        </td>
                        <td>
                            <div v-for="it in order.items" :key="it.id" style="font-size: 12.5px;">
                                {{ it.product_name }} ({{ it.weight_label }}) × {{ it.quantity }}
                            </div>
                        </td>
                        <td>
                            <strong>{{ store.formatPrice(order.total) }}</strong>
                            <div v-if="order.coupon_code" class="badge badge-green">{{ order.coupon_code }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ order.payment_method_name }}</div>
                            <div v-if="order.sender_number" class="mono" style="font-size: 12px;">From: {{ order.sender_number }}</div>
                            <div v-if="order.trx_id" class="mono" style="font-size: 12px; color: var(--joy-red); font-weight: 700;">Trx: {{ order.trx_id }}</div>
                        </td>
                        <td>
                            <select class="select" style="padding: 6px 8px; font-size: 12.5px;" :value="order.payment_status" @change="updateStatus(order, { payment_status: $event.target.value })">
                                <option value="pending">Pending</option>
                                <option value="awaiting_verification">Awaiting Verification</option>
                                <option value="paid">Paid (Verified)</option>
                                <option value="failed">Failed</option>
                            </select>
                        </td>
                        <td>
                            <select class="select" style="padding: 6px 8px; font-size: 12.5px;" :value="order.order_status" @change="updateStatus(order, { order_status: $event.target.value })">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
