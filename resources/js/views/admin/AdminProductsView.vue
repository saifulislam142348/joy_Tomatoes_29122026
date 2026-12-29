<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X, Upload } from 'lucide-vue-next';
import api from '@/services/api';
import { useStore } from '@/stores/store';
import { useToast } from '@/stores/toast';

const store = useStore();
const toast = useToast();
const products = ref([]);
const categories = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);
const uploading = ref(false);

const emptyVariant = () => ({
    weight_label: '500g Bottle',
    sku: '',
    retail_price: 120,
    sale_price: null,
    wholesale_price: 90,
    min_wholesale_qty: 6,
    stock: 100,
    is_default: false,
});

const form = ref({
    category_id: 1,
    name: '',
    slug: '',
    short_description: '',
    description: '',
    ingredients: '',
    bsti_code: 'BDS: 512',
    image_url: '/images/joy/product-hot-tomato-sauce.jpg',
    is_featured: true,
    is_wholesale_ready: true,
    status: 'active',
    sort_order: 1,
    variants: [emptyVariant()],
});

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/products');
        products.value = data.data || [];
        categories.value = data.categories || [];
    } finally {
        loading.value = false;
    }
}

function openCreate() {
    editingId.value = null;
    form.value = {
        category_id: categories.value[0]?.id || 1,
        name: '',
        slug: '',
        short_description: '',
        description: '',
        ingredients: '',
        bsti_code: 'BDS: 512',
        image_url: '/images/joy/product-hot-tomato-sauce.jpg',
        is_featured: true,
        is_wholesale_ready: true,
        status: 'active',
        sort_order: products.value.length + 1,
        variants: [{ ...emptyVariant(), is_default: true }],
    };
    modalOpen.value = true;
}

function openEdit(p) {
    editingId.value = p.id;
    form.value = {
        category_id: p.category_id,
        name: p.name,
        slug: p.slug,
        short_description: p.short_description || '',
        description: p.description || '',
        ingredients: p.ingredients || '',
        bsti_code: p.bsti_code || '',
        image_url: p.image_url || '',
        is_featured: Boolean(p.is_featured),
        is_wholesale_ready: Boolean(p.is_wholesale_ready),
        status: p.status,
        sort_order: p.sort_order || 0,
        variants: (p.variants || []).map((v) => ({ ...v })),
    };
    if (!form.value.variants.length) form.value.variants.push({ ...emptyVariant(), is_default: true });
    modalOpen.value = true;
}

function addVariant() {
    form.value.variants.push(emptyVariant());
}

function removeVariant(idx) {
    if (form.value.variants.length === 1) return;
    form.value.variants.splice(idx, 1);
}

async function handleUpload(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    uploading.value = true;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const { data } = await api.post('/admin/upload', fd, { headers: { 'Content-Type': 'multipart/form-data' } });
        form.value.image_url = data.url;
        toast.success('ছবি আপলোড হয়েছে।');
    } finally {
        uploading.value = false;
        e.target.value = '';
    }
}

async function save() {
    saving.value = true;
    try {
        if (editingId.value) {
            await api.put(`/admin/products/${editingId.value}`, form.value);
            toast.success('প্রোডাক্ট ও ওজন আপডেট হয়েছে।');
        } else {
            await api.post('/admin/products', form.value);
            toast.success('নতুন প্রোডাক্ট যোগ হয়েছে।');
        }
        modalOpen.value = false;
        await load();
    } catch (err) {
        toast.error(err.response?.data?.message || 'সংরক্ষণ করা যায়নি।');
    } finally {
        saving.value = false;
    }
}

async function remove(p) {
    if (!confirm(`"${p.name}" ডিলিট করবেন?`)) return;
    await api.delete(`/admin/products/${p.id}`);
    toast.success('ডিলিট হয়েছে।');
    await load();
}

onMounted(load);
</script>

<template>
    <div>
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <div>
                    <h3>প্রোডাক্ট ও ডাইনামিক ওজন (Variants)</h3>
                    <p class="subtle" style="font-size: 13px;">প্রতিটি পণ্যে খুচরা ও পাইকারি (B2B) রেটসহ যত খুশি ওজন/প্যাক সাইজ যোগ করুন।</p>
                </div>
                <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন প্রোডাক্ট</button>
            </div>

            <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
            <div v-else class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>প্রোডাক্ট</th><th>ক্যাটাগরি</th><th>ডাইনামিক ওজন ও দাম</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in products" :key="p.id">
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img :src="p.image_url" :alt="p.name" class="thumb-sm" />
                                    <div>
                                        <strong>{{ p.name }}</strong>
                                        <div class="subtle" style="font-size: 12px;">{{ p.bsti_code }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ p.category?.name }}</td>
                            <td>
                                <div v-for="v in p.variants" :key="v.id" style="font-size: 12.5px; margin-bottom: 2px;">
                                    <strong>{{ v.weight_label }}</strong>:
                                    B2C {{ store.formatPrice(v.sale_price || v.retail_price) }} ·
                                    <span style="color: var(--joy-green);">B2B {{ store.formatPrice(v.wholesale_price) }}</span>
                                    (MOQ {{ v.min_wholesale_qty }})
                                </div>
                            </td>
                            <td><span class="badge" :class="p.status === 'active' ? 'badge-green' : 'badge-amber'">{{ p.status }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn btn-ghost btn-icon" @click="openEdit(p)"><Pencil :size="15" /></button>
                                    <button type="button" class="btn btn-danger btn-icon" @click="remove(p)"><Trash2 :size="15" /></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog" style="max-width: 820px;">
                <div class="modal-header">
                    <h3>{{ editingId ? 'প্রোডাক্ট এডিট করুন' : 'নতুন প্রোডাক্ট যোগ করুন' }}</h3>
                    <button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button>
                </div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="field">
                                <label>প্রোডাক্টের নাম *</label>
                                <input v-model="form.name" type="text" class="input" required />
                            </div>
                            <div class="field">
                                <label>ক্যাটাগরি *</label>
                                <select v-model="form.category_id" class="select">
                                    <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="field">
                            <label>ছোট বিবরণ</label>
                            <textarea v-model="form.short_description" class="textarea" style="min-height: 60px;"></textarea>
                        </div>
                        <div class="field">
                            <label>বিস্তারিত বিবরণ</label>
                            <textarea v-model="form.description" class="textarea" style="min-height: 80px;"></textarea>
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label>ইমেজ URL</label>
                                <input v-model="form.image_url" type="text" class="input" />
                            </div>
                            <div class="field">
                                <label>নতুন ছবি আপলোড</label>
                                <label class="btn btn-outline" style="width: fit-content; cursor: pointer;">
                                    <Upload :size="15" /> {{ uploading ? 'আপলোড হচ্ছে…' : 'ছবি বেছে নিন' }}
                                    <input type="file" accept="image/*" style="display: none;" @change="handleUpload" />
                                </label>
                            </div>
                        </div>

                        <!-- Dynamic Weight Variants Editor -->
                        <div style="border-top: 1px solid var(--border); padding-top: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <strong>ডাইনামিক ওজন ও দাম (B2C / B2B)</strong>
                                <button type="button" class="btn btn-dark btn-sm" @click="addVariant"><Plus :size="14" /> ওজন যোগ করুন</button>
                            </div>
                            <div v-for="(v, idx) in form.variants" :key="idx" style="padding: 12px; border-radius: 8px; background: var(--bg); border: 1px solid var(--border); margin-bottom: 10px;">
                                <div class="form-row" style="grid-template-columns: 1.5fr 1fr 1fr 1fr;">
                                    <div class="field"><label>ওজন/প্যাক *</label><input v-model="v.weight_label" class="input" required placeholder="4.5 kg Jar" /></div>
                                    <div class="field"><label>খুচরা (৳)</label><input v-model.number="v.retail_price" type="number" class="input" required /></div>
                                    <div class="field"><label>অফার (৳)</label><input v-model.number="v.sale_price" type="number" class="input" placeholder="ঐচ্ছিক" /></div>
                                    <div class="field"><label>পাইকারি B2B (৳)</label><input v-model.number="v.wholesale_price" type="number" class="input" required /></div>
                                </div>
                                <div class="form-row" style="grid-template-columns: 1fr 1fr 1fr auto; margin-top: 8px; align-items: end;">
                                    <div class="field"><label>B2B MOQ</label><input v-model.number="v.min_wholesale_qty" type="number" class="input" min="1" /></div>
                                    <div class="field"><label>স্টক</label><input v-model.number="v.stock" type="number" class="input" min="0" /></div>
                                    <label class="checkbox-row" style="height: 40px;"><input v-model="v.is_default" type="checkbox" /> ডিফল্ট</label>
                                    <button type="button" class="btn btn-danger btn-icon" @click="removeVariant(idx)"><Trash2 :size="15" /></button>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field"><label>BSTI কোড</label><input v-model="form.bsti_code" class="input" /></div>
                            <div class="field">
                                <label>স্ট্যাটাস</label>
                                <select v-model="form.status" class="select">
                                    <option value="active">Active</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" @click="modalOpen = false">বাতিল</button>
                        <button type="submit" class="btn btn-primary" :disabled="saving">সংরক্ষণ করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
