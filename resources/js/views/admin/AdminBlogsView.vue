<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const posts = ref([]);
const modalOpen = ref(false);
const editingId = ref(null);
const form = ref({ title: '', category: 'রেসিপি', excerpt: '', content: '', cover_image: '/images/joy/blog-chicken.jpg', author: 'JOY Kitchen', read_time: '4 মিনিট পড়া', is_published: true });

async function load() {
    const { data } = await api.get('/admin/blogs');
    posts.value = data.data || [];
}
function openCreate() {
    editingId.value = null;
    form.value = { title: '', category: 'রেসিপি', excerpt: '', content: '', cover_image: '/images/joy/blog-chicken.jpg', author: 'JOY Kitchen', read_time: '4 মিনিট পড়া', is_published: true };
    modalOpen.value = true;
}
function openEdit(p) {
    editingId.value = p.id;
    form.value = { ...p };
    modalOpen.value = true;
}
async function save() {
    if (editingId.value) await api.put(`/admin/blogs/${editingId.value}`, form.value);
    else await api.post('/admin/blogs', form.value);
    toast.success('ব্লগ সংরক্ষণ হয়েছে।');
    modalOpen.value = false;
    await load();
}
async function remove(p) {
    if (!confirm('ব্লগটি ডিলিট করবেন?')) return;
    await api.delete(`/admin/blogs/${p.id}`);
    await load();
}
onMounted(load);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <h3>ব্লগ ও রেসিপি কনটেন্ট</h3>
            <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন পোস্ট</button>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>পোস্ট</th><th>ক্যাটাগরি</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr></thead>
                <tbody>
                    <tr v-for="p in posts" :key="p.id">
                        <td><div style="display: flex; align-items: center; gap: 12px;"><img :src="p.cover_image" class="thumb-sm" /><strong>{{ p.title }}</strong></div></td>
                        <td><span class="badge badge-red">{{ p.category }}</span></td>
                        <td><span class="badge" :class="p.is_published ? 'badge-green' : 'badge-amber'">{{ p.is_published ? 'Published' : 'Draft' }}</span></td>
                        <td><div class="table-actions"><button type="button" class="btn btn-ghost btn-icon" @click="openEdit(p)"><Pencil :size="15" /></button><button type="button" class="btn btn-danger btn-icon" @click="remove(p)"><Trash2 :size="15" /></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog">
                <div class="modal-header"><h3>ব্লগ পোস্ট ফর্ম</h3><button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button></div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="field"><label>টাইটেল *</label><input v-model="form.title" class="input" required /></div>
                        <div class="form-row">
                            <div class="field"><label>ক্যাটাগরি</label><input v-model="form.category" class="input" /></div>
                            <div class="field"><label>কভার ইমেজ URL</label><input v-model="form.cover_image" class="input" /></div>
                        </div>
                        <div class="field"><label>সংক্ষিপ্ত সারাংশ</label><textarea v-model="form.excerpt" class="textarea" style="min-height: 60px;"></textarea></div>
                        <div class="field"><label>সম্পূর্ণ লেখা *</label><textarea v-model="form.content" class="textarea" style="min-height: 150px;" required></textarea></div>
                        <label class="checkbox-row"><input v-model="form.is_published" type="checkbox" /> পাবলিশ করুন</label>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline" @click="modalOpen = false">বাতিল</button><button type="submit" class="btn btn-primary">সংরক্ষণ</button></div>
                </form>
            </div>
        </div>
    </section>
</template>
