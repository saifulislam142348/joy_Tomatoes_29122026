<script setup>
import { ref, onMounted } from 'vue';
import { Check, Trash2 } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const items = ref([]);

async function load() {
    const { data } = await api.get('/admin/wholesale');
    items.value = data.data || [];
}
async function toggle(inq) {
    const { data } = await api.put(`/admin/wholesale/${inq.id}`, { is_reviewed: !inq.is_reviewed });
    inq.is_reviewed = data.data.is_reviewed;
    toast.success('স্ট্যাটাস আপডেট হয়েছে।');
}
async function remove(inq) {
    if (!confirm('আবেদনটি ডিলিট করবেন?')) return;
    await api.delete(`/admin/wholesale/${inq.id}`);
    items.value = items.value.filter((x) => x.id !== inq.id);
}
onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header"><h3>পাইকারি / B2B ডিলার আবেদনসমূহ</h3></div>
        <div v-if="!items.length" class="empty-state">কোনো আবেদন নেই।</div>
        <div v-else class="table-wrap">
            <table class="data-table">
                <thead><tr><th>প্রতিষ্ঠান</th><th>যোগাযোগ</th><th>চাহিদা ও আগ্রহ</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr></thead>
                <tbody>
                    <tr v-for="inq in items" :key="inq.id">
                        <td><strong>{{ inq.business_name }}</strong><div class="subtle" style="font-size: 12px;">{{ inq.location }}</div></td>
                        <td>{{ inq.contact_name }}<div class="mono" style="font-size: 12px;">{{ inq.phone }}</div></td>
                        <td><div>{{ inq.estimated_monthly_qty }}</div><div class="subtle" style="font-size: 12px;">{{ inq.products_interest }}</div></td>
                        <td><span class="badge" :class="inq.is_reviewed ? 'badge-green' : 'badge-red'">{{ inq.is_reviewed ? 'Reviewed' : 'New' }}</span></td>
                        <td>
                            <div class="table-actions">
                                <button type="button" class="btn btn-outline btn-sm" @click="toggle(inq)"><Check :size="14" /> {{ inq.is_reviewed ? 'Unread' : 'Reviewed' }}</button>
                                <button type="button" class="btn btn-danger btn-icon" @click="remove(inq)"><Trash2 :size="15" /></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
