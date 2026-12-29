<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const videos = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({ title: '', channel_name: '', youtube_url: '', thumbnail_url: '', duration_label: '', sort_order: 1, is_active: true });

async function load() {
    const { data } = await api.get('/admin/videos');
    videos.value = data.data || [];
}
function openCreate() {
    editingId.value = null;
    form.value = { title: '', channel_name: '', youtube_url: '', thumbnail_url: '', duration_label: '03:30', sort_order: videos.value.length + 1, is_active: true };
    modalOpen.value = true;
}
function openEdit(v) {
    editingId.value = v.id;
    form.value = { ...v };
    modalOpen.value = true;
}
async function save() {
    if (editingId.value) await api.put(`/admin/videos/${editingId.value}`, form.value);
    else await api.post('/admin/videos', form.value);
    toast.success('ভিডিও সংরক্ষণ হয়েছে।');
    modalOpen.value = false;
    await load();
}
async function remove(v) {
    if (!confirm('ভিডিওটি ডিলিট করবেন?')) return;
    await api.delete(`/admin/videos/${v.id}`);
    await load();
}
onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <div>
                <h3>YouTube প্রোডাক্ট ভিডিও (ইউটিউবার রিভিউ)</h3>
                <p class="subtle" style="font-size: 13px;">যেকোনো YouTube লিংক পেস্ট করলেই অটোমেটিক এমবেড হয়ে সাইটে মডাল প্লেয়ারে ওপেন হবে।</p>
            </div>
            <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন ভিডিও</button>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>ভিডিও</th><th>চ্যানেল</th><th>YouTube ID</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr></thead>
                <tbody>
                    <tr v-for="v in videos" :key="v.id">
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img :src="v.thumbnail_url" class="thumb-sm" />
                                <strong>{{ v.title }}</strong>
                            </div>
                        </td>
                        <td>{{ v.channel_name }}</td>
                        <td class="mono">{{ v.youtube_id }}</td>
                        <td><span class="badge" :class="v.is_active ? 'badge-green' : 'badge-neutral'">{{ v.is_active ? 'Active' : 'Off' }}</span></td>
                        <td><div class="table-actions"><button type="button" class="btn btn-ghost btn-icon" @click="openEdit(v)"><Pencil :size="15" /></button><button type="button" class="btn btn-danger btn-icon" @click="remove(v)"><Trash2 :size="15" /></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog">
                <div class="modal-header"><h3>YouTube ভিডিও ফর্ম</h3><button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button></div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="field"><label>ভিডিও টাইটেল *</label><input v-model="form.title" class="input" required /></div>
                        <div class="field"><label>YouTube URL *</label><input v-model="form.youtube_url" class="input" placeholder="https://www.youtube.com/watch?v=..." required /></div>
                        <div class="form-row">
                            <div class="field"><label>ইউটিউবার / চ্যানেল নাম</label><input v-model="form.channel_name" class="input" /></div>
                            <div class="field"><label>সময়কাল</label><input v-model="form.duration_label" class="input" placeholder="04:15" /></div>
                        </div>
                        <div class="field"><label>কাস্টম থাম্বনেইল (ঐচ্ছিক)</label><input v-model="form.thumbnail_url" class="input" /></div>
                        <label class="checkbox-row"><input v-model="form.is_active" type="checkbox" /> সক্রিয়</label>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline" @click="modalOpen = false">বাতিল</button><button type="submit" class="btn btn-primary">সংরক্ষণ</button></div>
                </form>
            </div>
        </div>
    </section>
</template>
