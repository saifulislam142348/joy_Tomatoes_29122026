<script setup>
import { ref, onMounted } from 'vue';
import { MailOpen, Mail, Trash2 } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const messages = ref([]);
const loading = ref(true);

async function loadMessages() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/messages');
        messages.value = data.data || [];
    } catch {
        toast.error('Failed to load messages.');
    } finally {
        loading.value = false;
    }
}

async function toggleRead(msg) {
    try {
        const { data } = await api.put(`/admin/messages/${msg.id}`, {
            is_read: !msg.is_read,
        });
        msg.is_read = data.data.is_read;
        toast.success(msg.is_read ? 'Marked as read.' : 'Marked as unread.');
    } catch {
        toast.error('Could not update message.');
    }
}

async function deleteMessage(msg) {
    if (!window.confirm(`Delete inquiry from ${msg.name}?`)) return;
    try {
        await api.delete(`/admin/messages/${msg.id}`);
        messages.value = messages.value.filter((item) => item.id !== msg.id);
        toast.success('Message deleted.');
    } catch {
        toast.error('Could not delete message.');
    }
}

function formatDate(value) {
    if (!value) return '';
    return new Date(value).toLocaleString(undefined, {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}

onMounted(loadMessages);
</script>

<template>
    <section class="admin-panel-card">
        <div class="admin-panel-header">
            <div>
                <h3>Contact Inquiries</h3>
                <p style="font-size: 13px; color: var(--ink-subtle);">
                    Messages submitted through the public portfolio contact form.
                </p>
            </div>
            <span class="mono-label">{{ messages.filter((m) => !m.is_read).length }} unread</span>
        </div>

        <div v-if="loading" class="empty-state">Loading inbox…</div>
        <div v-else-if="messages.length === 0" class="empty-state">Your inbox is empty.</div>
        <div v-else class="messages-list">
            <article
                v-for="msg in messages"
                :key="msg.id"
                class="message-row"
                :class="{ unread: !msg.is_read }"
            >
                <div class="message-row-top">
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <strong>{{ msg.name }}</strong>
                            <a :href="`mailto:${msg.email}`" class="mono-label" style="text-transform: none;">
                                {{ msg.email }}
                            </a>
                            <span v-if="!msg.is_read" class="badge badge-accent">Unread</span>
                            <span v-else class="badge badge-neutral">Read</span>
                        </div>
                        <div style="font-weight: 500; margin-top: 4px;">
                            {{ msg.subject || 'Portfolio Inquiry' }}
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="mono-label">{{ formatDate(msg.created_at) }}</span>
                        <button
                            type="button"
                            class="btn btn-outline btn-sm"
                            @click="toggleRead(msg)"
                        >
                            <component :is="msg.is_read ? Mail : MailOpen" :size="14" />
                            <span>{{ msg.is_read ? 'Unread' : 'Mark Read' }}</span>
                        </button>
                        <button
                            type="button"
                            class="btn btn-danger btn-icon"
                            title="Delete"
                            @click="deleteMessage(msg)"
                        >
                            <Trash2 :size="15" />
                        </button>
                    </div>
                </div>

                <p class="message-body-text">{{ msg.message }}</p>
            </article>
        </div>
    </section>
</template>
