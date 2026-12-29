<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const methods = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);

const form = ref({
    name: '',
    type: 'personal_mfs',
    account_number: '',
    account_type: 'Personal',
    instructions: '',
    accent_color: '#E2136E',
    is_active: true,
    sort_order: 1,
    api_mode: 'sandbox',
    api_provider: 'SSLCommerz',
    store_id: '',
    store_password: '',
});

async function load() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/payment-methods');
        methods.value = data.data || [];
    } finally {
        loading.value = false;
    }
}

function openCreate() {
    editingId.value = null;
    form.value = {
        name: '', type: 'personal_mfs', account_number: '', account_type: 'Personal',
        instructions: '', accent_color: '#E2136E', is_active: true, sort_order: methods.value.length + 1,
        api_mode: 'sandbox', api_provider: 'bKash API', store_id: '', store_password: '',
    };
    modalOpen.value = true;
}

function openEdit(pm) {
    editingId.value = pm.id;
    form.value = {
        name: pm.name,
        type: pm.type,
        account_number: pm.account_number || '',
        account_type: pm.account_type || 'Personal',
        instructions: pm.instructions || '',
        accent_color: pm.accent_color || '#D11F1F',
        is_active: Boolean(pm.is_active),
        sort_order: pm.sort_order || 0,
        api_mode: pm.api_config?.mode || 'sandbox',
        api_provider: pm.api_config?.provider || 'SSLCommerz',
        store_id: pm.api_config?.store_id || '',
        store_password: pm.api_config?.store_password || '',
    };
    modalOpen.value = true;
}

async function save() {
    saving.value = true;
    const payload = {
        name: form.value.name,
        type: form.value.type,
        account_number: form.value.account_number || null,
        account_type: form.value.account_type || null,
        instructions: form.value.instructions || null,
        accent_color: form.value.accent_color,
        is_active: form.value.is_active,
        sort_order: form.value.sort_order,
        api_config: form.value.type === 'api_gateway' ? {
            mode: form.value.api_mode,
            provider: form.value.api_provider,
            store_id: form.value.store_id,
            store_password: form.value.store_password,
        } : null,
    };

    try {
        if (editingId.value) {
            await api.put(`/admin/payment-methods/${editingId.value}`, payload);
            toast.success('পেমেন্ট মেথড আপডেট হয়েছে।');
        } else {
            await api.post('/admin/payment-methods', payload);
            toast.success('নতুন পেমেন্ট মেথড যোগ হয়েছে।');
        }
        modalOpen.value = false;
        await load();
    } catch {
        toast.error('সংরক্ষণ করা যায়নি।');
    } finally {
        saving.value = false;
    }
}

async function remove(pm) {
    if (!confirm(`"${pm.name}" ডিলিট করবেন?`)) return;
    await api.delete(`/admin/payment-methods/${pm.id}`);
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
                    <h3>ডুয়াল পেমেন্ট গেটওয়ে ও পার্সোনাল MFS</h3>
                    <p class="subtle" style="font-size: 13px;">API পেমেন্ট গেটওয়ে এবং পার্সোনাল বিকাশ, নগদ, রকেট ও Upay নম্বর এখানে যোগ বা পরিবর্তন করুন।</p>
                </div>
                <button type="button" class="btn btn-primary" @click="openCreate"><Plus :size="16" /> নতুন পেমেন্ট যোগ করুন</button>
            </div>

            <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
            <div v-else class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>পেমেন্ট নাম</th><th>সিস্টেম ধরন</th><th>নম্বর / কনফিগ</th><th>স্ট্যাটাস</th><th style="text-align: right;">অ্যাকশন</th></tr>
                    </thead>
                    <tbody>
                        <tr v-for="pm in methods" :key="pm.id">
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span class="payment-dot" :style="{ background: pm.accent_color }"></span>
                                    <div>
                                        <strong>{{ pm.name }}</strong>
                                        <div class="subtle" style="font-size: 12px;">{{ pm.account_type }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" :class="pm.type === 'api_gateway' ? 'badge-info' : (pm.type === 'personal_mfs' ? 'badge-red' : 'badge-green')">
                                    {{ pm.type === 'api_gateway' ? 'API Gateway' : (pm.type === 'personal_mfs' ? 'Personal MFS' : 'COD') }}
                                </span>
                            </td>
                            <td class="mono">
                                <span v-if="pm.type === 'personal_mfs'">{{ pm.account_number }}</span>
                                <span v-else-if="pm.type === 'api_gateway'">{{ pm.api_config?.provider }} ({{ pm.api_config?.mode }})</span>
                                <span v-else>—</span>
                            </td>
                            <td><span class="badge" :class="pm.is_active ? 'badge-green' : 'badge-neutral'">{{ pm.is_active ? 'Active' : 'Off' }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn btn-ghost btn-icon" @click="openEdit(pm)"><Pencil :size="15" /></button>
                                    <button type="button" class="btn btn-danger btn-icon" @click="remove(pm)"><Trash2 :size="15" /></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h3>{{ editingId ? 'পেমেন্ট মেথড এডিট' : 'নতুন পেমেন্ট মেথড' }}</h3>
                    <button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false"><X :size="18" /></button>
                </div>
                <form @submit.prevent="save" style="display: contents;">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="field">
                                <label>নাম *</label>
                                <input v-model="form.name" type="text" class="input" placeholder="bKash Personal / Upay / SSLCommerz" required />
                            </div>
                            <div class="field">
                                <label>সিস্টেমের ধরন *</label>
                                <select v-model="form.type" class="select">
                                    <option value="personal_mfs">Personal MFS (bKash / Nagad / Rocket)</option>
                                    <option value="api_gateway">API Payment Gateway</option>
                                    <option value="cod">Cash on Delivery</option>
                                </select>
                            </div>
                        </div>

                        <div v-if="form.type === 'personal_mfs'" class="form-row">
                            <div class="field">
                                <label>অ্যাকাউন্ট নম্বর *</label>
                                <input v-model="form.account_number" type="text" class="input" placeholder="017XXXXXXXX" />
                            </div>
                            <div class="field">
                                <label>অ্যাকাউন্ট ধরন</label>
                                <select v-model="form.account_type" class="select">
                                    <option>Personal</option>
                                    <option>Agent</option>
                                    <option>Merchant</option>
                                </select>
                            </div>
                        </div>

                        <div v-if="form.type === 'api_gateway'" class="form-stack">
                            <div class="form-row">
                                <div class="field">
                                    <label>গেটওয়ে প্রোভাইডার</label>
                                    <input v-model="form.api_provider" type="text" class="input" placeholder="SSLCommerz / bKash API / Nagad API" />
                                </div>
                                <div class="field">
                                    <label>মোড</label>
                                    <select v-model="form.api_mode" class="select">
                                        <option value="sandbox">Sandbox (Testing)</option>
                                        <option value="live">Live (Production)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label>Store ID / App Key</label>
                                    <input v-model="form.store_id" type="text" class="input" />
                                </div>
                                <div class="field">
                                    <label>Store Password / Secret</label>
                                    <input v-model="form.store_password" type="password" class="input" />
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label>নির্দেশনা (গ্রাহকের জন্য)</label>
                            <textarea v-model="form.instructions" class="textarea" style="min-height: 76px;"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label>ব্র্যান্ড কালার</label>
                                <input v-model="form.accent_color" type="color" class="input" style="height: 42px; padding: 4px;" />
                            </div>
                            <div class="field">
                                <label>ক্রম (Order)</label>
                                <input v-model.number="form.sort_order" type="number" class="input" />
                            </div>
                        </div>

                        <label class="checkbox-row"><input v-model="form.is_active" type="checkbox" /> সক্রিয় (Active)</label>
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
