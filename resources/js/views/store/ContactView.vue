<script setup>
import { ref } from 'vue';
import { MapPin, Phone, Mail, Facebook, Send, CheckCircle2 } from 'lucide-vue-next';
import api from '@/services/api';
import { useStore } from '@/stores/store';
import { useToast } from '@/stores/toast';

const store = useStore();
const toast = useToast();

const form = ref({ name: '', email: '', subject: '', message: '' });
const submitting = ref(false);
const sent = ref(false);

async function submit() {
    submitting.value = true;
    sent.value = false;
    try {
        await api.post('/contact', form.value);
        sent.value = true;
        form.value = { name: '', email: '', subject: '', message: '' };
        toast.success('আপনার বার্তা সফলভাবে পাঠানো হয়েছে!');
    } catch (err) {
        toast.error(err.response?.data?.message || 'বার্তা পাঠানো যায়নি।');
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <section class="section">
        <div class="container">
            <div style="margin-bottom: 32px;">
                <span style="display:block;font-size:12.5px;font-weight:700;color:var(--joy-red);margin-bottom:4px;">যোগাযোগ</span>
                <h1 class="section-title">আমাদের সাথে যোগাযোগ করুন</h1>
            </div>

            <div class="checkout-grid" style="padding: 0;">
                <div class="card-panel form-stack">
                    <h3>সরাসরি ঠিকানা ও সাপোর্ট</h3>
                    <div style="display: flex; gap: 12px; align-items: flex-start;">
                        <MapPin :size="20" style="color: var(--joy-red); flex-shrink: 0; margin-top: 2px;" />
                        <div>
                            <strong>অফিস ও ফ্যাক্টরি</strong>
                            <p class="muted">{{ store.state.settings.address || 'চিতাশাল, পাগলা, ফতুল্লা, নারায়ণগঞ্জ' }}</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <Phone :size="20" style="color: var(--joy-red); flex-shrink: 0;" />
                        <div>
                            <strong>ফোন নম্বর</strong>
                            <p class="muted">{{ store.state.settings.contact_phone || '01700-000000' }}</p>
                        </div>
                    </div>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <Mail :size="20" style="color: var(--joy-red); flex-shrink: 0;" />
                        <div>
                            <strong>Gmail / ইমেইল</strong>
                            <p class="muted">{{ store.state.settings.contact_email || 'joyfoodbeverage@gmail.com' }}</p>
                        </div>
                    </div>
                    <div style="padding-top: 8px;">
                        <a
                            :href="store.state.settings.facebook_url || 'https://www.facebook.com/profile.php?id=61587822448111&mibextid=ZbWKwLm'"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary"
                        >
                            <Facebook :size="16" />
                            JOY Facebook Page ভিজিট করুন
                        </a>
                    </div>
                </div>

                <div class="card-panel">
                    <h3 style="margin-bottom: 14px;">বার্তা পাঠান</h3>
                    <div v-if="sent" class="badge badge-green" style="padding: 10px 14px; margin-bottom: 14px;">
                        <CheckCircle2 :size="15" /> ধন্যবাদ! আমরা শীঘ্রই উত্তর দেব।
                    </div>
                    <form class="form-stack" @submit.prevent="submit">
                        <div class="form-row">
                            <div class="field">
                                <label for="ct-name">আপনার নাম *</label>
                                <input id="ct-name" v-model="form.name" type="text" class="input" required />
                            </div>
                            <div class="field">
                                <label for="ct-email">ইমেইল *</label>
                                <input id="ct-email" v-model="form.email" type="email" class="input" required />
                            </div>
                        </div>
                        <div class="field">
                            <label for="ct-subj">বিষয়</label>
                            <input id="ct-subj" v-model="form.subject" type="text" class="input" />
                        </div>
                        <div class="field">
                            <label for="ct-msg">বার্তা *</label>
                            <textarea id="ct-msg" v-model="form.message" class="textarea" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" :disabled="submitting" style="width: fit-content;">
                            <Send :size="15" />
                            {{ submitting ? 'পাঠানো হচ্ছে…' : 'বার্তা পাঠান' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
