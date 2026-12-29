<script setup>
import { ref, onMounted } from 'vue';
import { Save } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const saving = ref(false);
const settings = ref({
    brand_name: '', manufacturer: '', tagline: '', logo_url: '', announcement_text: '',
    about_title: '', about_body: '', bsti_note: '', address: '', contact_phone: '',
    contact_email: '', facebook_url: '', youtube_url: '', delivery_inside: '70',
    delivery_outside: '130', free_delivery_min: '1500',
});

onMounted(async () => {
    const { data } = await api.get('/admin/settings');
    settings.value = { ...settings.value, ...(data.data || {}) };
});

async function save() {
    saving.value = true;
    try {
        await api.put('/admin/settings', { settings: settings.value });
        toast.success('সেটিংস সংরক্ষণ হয়েছে!');
    } finally {
        saving.value = false;
    }
}
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <div>
                <h3>JOY ব্র্যান্ড, ঠিকানা, ফোন ও Facebook সেটিংস</h3>
                <p class="subtle" style="font-size: 13px;">এখানে পরিবর্তন করলে পুরো ওয়েবসাইটে সাথে সাথে আপডেট হবে।</p>
            </div>
        </div>
        <form class="form-stack" style="padding: 22px;" @submit.prevent="save">
            <div class="form-row">
                <div class="field"><label>ব্র্যান্ড নাম</label><input v-model="settings.brand_name" class="input" /></div>
                <div class="field"><label>প্রস্তুতকারক</label><input v-model="settings.manufacturer" class="input" /></div>
            </div>
            <div class="form-row">
                <div class="field"><label>লোগো URL</label><input v-model="settings.logo_url" class="input" /></div>
                <div class="field"><label>ট্যাগলাইন</label><input v-model="settings.tagline" class="input" /></div>
            </div>
            <div class="field"><label>উপরের অ্যানাউন্সমেন্ট বার (অফার টেক্সট)</label><input v-model="settings.announcement_text" class="input" /></div>
            <div class="field"><label>About Us শিরোনাম</label><input v-model="settings.about_title" class="input" /></div>
            <div class="field"><label>About Us বিস্তারিত</label><textarea v-model="settings.about_body" class="textarea"></textarea></div>
            <div class="form-row">
                <div class="field"><label>ফোন নম্বর</label><input v-model="settings.contact_phone" class="input" /></div>
                <div class="field"><label>Gmail / ইমেইল</label><input v-model="settings.contact_email" class="input" /></div>
            </div>
            <div class="field"><label>অফিস ও ফ্যাক্টরি ঠিকানা</label><input v-model="settings.address" class="input" /></div>
            <div class="form-row">
                <div class="field"><label>Facebook Page লিংক</label><input v-model="settings.facebook_url" class="input" /></div>
                <div class="field"><label>YouTube Channel লিংক</label><input v-model="settings.youtube_url" class="input" /></div>
            </div>
            <div class="form-row" style="grid-template-columns: repeat(3, 1fr);">
                <div class="field"><label>ডেলিভারি (ভেতরে ৳)</label><input v-model="settings.delivery_inside" class="input" /></div>
                <div class="field"><label>ডেলিভারি (বাইরে ৳)</label><input v-model="settings.delivery_outside" class="input" /></div>
                <div class="field"><label>ফ্রি ডেলিভারি (৳+)</label><input v-model="settings.free_delivery_min" class="input" /></div>
            </div>
            <button type="submit" class="btn btn-primary" :disabled="saving" style="width: fit-content;"><Save :size="15" /> সেটিংস সংরক্ষণ করুন</button>
        </form>
    </section>
</template>
