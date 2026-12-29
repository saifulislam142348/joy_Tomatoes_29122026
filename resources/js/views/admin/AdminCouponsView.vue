<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const coupons = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({
    code: '', title: '', description: '', applies_to: 'all', discount_type: 'percent',
    discount_value: 10, min_order_amount: 300, max_discount: 200, is_featured: true, is_active: true,
});

async function load() {
    const { data } = await api.get('/admin/coupons');
    coupons.value = data.data || [];
}
function openCreate() {
    editingId.value = null;
    form.value = { code: '', title: '', description: '', applies_to: 'all', discount_type: 'percent', discount_value: 10, min_order_amount: 300, max_discount: 200, is_featured: true, is_active: true };
    modalOpen.value = true;
}
function openEdit(c) {
    editingId.value = c.id;
    form.value = { ...c };
    modalOpen.value = true;
}
async function save() {
    if (editingId.value) await api.put(`/admin/coupons/${editingId.value}`, form.value);
    else await api.post('/admin/coupons', form.value);
    toast.success('কুপন সংরক্ষণ হয়েছে।');
    modalOpen.value = false;
    await load();
}
async function remove(c) {
    if (!confirm('কুপনটি ডিলিট করবেন?')) return;
    await api.delete(`/admin/coupons/${c.id}`);
    await load();
}
onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <div>
                <h3>অফার ও কুপন কোড</h3>
                <p class="subtle" style="font-size: 13px;">সব সক্রিয় কুপন সাইটের Offer মডালে দেখাবে এবং চেকআউটে প্রয়োগ করা যাবে।</p>
            </div>
            <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন কুপন</button>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>কোড</th><th>অফার</th><th>কার জন্য</th><th>ছাড়</th><th>ন্যূনতম</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr></thead>
                <tbody>
                    <tr v-for="c in coupons" :key="c.id">
                        <td class="mono" style="font-weight: 700; color: var(--joy-red);">{{ c.code }}</td>
                        <td><strong>{{ c.title }}</strong></td>
                        <td><span class="badge badge-info">{{ c.applies_to.toUpperCase() }}</span></td>
                        <td>{{ c.discount_type === 'percent' ? `${c.discount_value}%` : `৳${c.discount_value}` }}</td>
                        <td>৳{{ c.min_order_amount }}</td>
                        <td><span class="badge" :class="c.is_active ? 'badge-green' : 'badge-neutral'">{{ c.is_active ? 'Active' : 'Off' }}</span></td>
                        <td><div class="table-actions"><button type="button" class="btn btn-ghost btn-icon" @click="openEdit(c)"><Pencil :size="15" /></button><button type="button" class="btn btn-danger btn-icon" @click="remove(c)"><Trash2 :size="15" /></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog">
                <div class="modal-header"><h3>কুপন ফর্ম</h3><button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button></div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="field"><label>কুপন কোড *</label><input v-model="form.code" class="input mono" required placeholder="JOY10" /></div>
                            <div class="field"><label>প্রযোজ্য</label><select v-model="form.applies_to" class="select"><option value="all">সবার জন্য (B2C & B2B)</option><option value="b2c">শুধু খুচরা (B2C)</option><option value="b2b">শুধু পাইকারি (B2B)</option></select></div>
                        </div>
                        <div class="field"><label>টাইটেল *</label><input v-model="form.title" class="input" required /></div>
                        <div class="field"><label>বিবরণ</label><textarea v-model="form.description" class="textarea" style="min-height: 70px;"></textarea></div>
                        <div class="form-row">
                            <div class="field"><label>ছাড়ের ধরন</label><select v-model="form.discount_type" class="select"><option value="percent">শতকরা (%)</option><option value="fixed">নির্দিষ্ট টাকা (৳)</option></select></div>
                            <div class="field"><label>ছাড়ের মান *</label><input v-model.number="form.discount_value" type="number" class="input" required /></div>
                        </div>
                        <div class="form-row">
                            <div class="field"><label>ন্যূনতম অর্ডার (৳)</label><input v-model.number="form.min_order_amount" type="number" class="input" /></div>
                            <div class="field"><label>সর্বোচ্চ ছাড় (৳)</label><input v-model.number="form.max_discount" type="number" class="input" /></div>
                        </div>
                        <label class="checkbox-row"><input v-model="form.is_active" type="checkbox" /> সক্রিয়</label>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline" @click="modalOpen = false">বাতিল</button><button type="submit" class="btn btn-primary">সংরক্ষণ</button></div>
                </form>
            </div>
        </div>
    </section>
</template>
