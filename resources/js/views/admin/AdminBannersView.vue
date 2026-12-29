<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const banners = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({
    badge: '', title: '', subtitle: '', image_url: '/images/joy/banner-hot-sauce.jpg',
    cta_text: 'প্রোডাক্ট দেখুন', cta_url: '/products', theme: 'dark', sort_order: 1, is_active: true,
});

async function load() {
    const { data } = await api.get('/admin/banners');
    banners.value = data.data || [];
}
function openCreate() {
    editingId.value = null;
    form.value = { badge: '', title: '', subtitle: '', image_url: '/images/joy/banner-fruitila.jpg', cta_text: 'প্রোডাক্ট দেখুন', cta_url: '/products', theme: 'dark', sort_order: banners.value.length + 1, is_active: true };
    modalOpen.value = true;
}
function openEdit(b) {
    editingId.value = b.id;
    form.value = { ...b };
    modalOpen.value = true;
}
async function save() {
    if (editingId.value) await api.put(`/admin/banners/${editingId.value}`, form.value);
    else await api.post('/admin/banners', form.value);
    toast.success('ব্যানার সংরক্ষণ হয়েছে।');
    modalOpen.value = false;
    await load();
}
async function remove(b) {
    if (!confirm('ব্যানারটি ডিলিট করবেন?')) return;
    await api.delete(`/admin/banners/${b.id}`);
    await load();
}
onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <h3>অ্যানিমেটেড হিরো ব্যানার (৩+ স্লাইডার)</h3>
            <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন ব্যানার</button>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>ছবি ও টাইটেল</th><th>থিম</th><th>ক্রম</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr></thead>
                <tbody>
                    <tr v-for="b in banners" :key="b.id">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img :src="b.image_url" class="thumb-sm" />
                                <div><strong>{{ b.title }}</strong><div class="subtle" style="font-size: 12px;">{{ b.badge }}</div></div>
                            </div>
                        </td>
                        <td>{{ b.theme }}</td>
                        <td>{{ b.sort_order }}</td>
                        <td><span class="badge" :class="b.is_active ? 'badge-green' : 'badge-neutral'">{{ b.is_active ? 'Active' : 'Off' }}</span></td>
                        <td><div class="table-actions"><button type="button" class="btn btn-ghost btn-icon" @click="openEdit(b)"><Pencil :size="15" /></button><button type="button" class="btn btn-danger btn-icon" @click="remove(b)"><Trash2 :size="15" /></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog">
                <div class="modal-header"><h3>ব্যানার ফর্ম</h3><button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button></div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="field"><label>ব্যাজ</label><input v-model="form.badge" class="input" /></div>
                            <div class="field"><label>থিম</label><select v-model="form.theme" class="select"><option value="dark">Dark Overlay</option><option value="light">Light Overlay</option></select></div>
                        </div>
                        <div class="field"><label>হেডলাইন *</label><input v-model="form.title" class="input" required /></div>
                        <div class="field"><label>সাবটাইটেল</label><textarea v-model="form.subtitle" class="textarea" style="min-height: 70px;"></textarea></div>
                        <div class="field"><label>ছবির URL *</label><input v-model="form.image_url" class="input" required /></div>
                        <div class="form-row">
                            <div class="field"><label>CTA বাটন টেক্সট</label><input v-model="form.cta_text" class="input" /></div>
                            <div class="field"><label>CTA লিংক</label><input v-model="form.cta_url" class="input" /></div>
                        </div>
                        <label class="checkbox-row"><input v-model="form.is_active" type="checkbox" /> সক্রিয়</label>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline" @click="modalOpen = false">বাতিল</button><button type="submit" class="btn btn-primary">সংরক্ষণ</button></div>
                </form>
            </div>
        </div>
    </section>
</template>
