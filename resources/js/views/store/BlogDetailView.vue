<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowLeft } from 'lucide-vue-next';
import api from '@/services/api';

const route = useRoute();
const post = ref(null);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get(`/store/blogs/${route.params.slug}`);
        post.value = data.data;
        document.title = `${post.value.title} — JOY Blog`;
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <article class="container" style="max-width: 820px; padding: 36px 24px 64px;">
        <router-link to="/blog" class="btn btn-ghost btn-sm" style="margin-bottom: 16px;">
            <ArrowLeft :size="15" /> ব্লগ তালিকায় ফিরুন
        </router-link>
        <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
        <template v-else-if="post">
            <span class="badge badge-red" style="margin-bottom: 10px;">{{ post.category }}</span>
            <h1 style="font-size: clamp(1.8rem, 3vw, 2.6rem); font-weight: 800; line-height: 1.25; margin-bottom: 10px;">
                {{ post.title }}
            </h1>
            <p class="subtle" style="margin-bottom: 24px;">{{ post.author }} · {{ post.read_time }}</p>
            <img :src="post.cover_image || '/images/joy/blog-chicken.jpg'" :alt="post.title" style="width: 100%; border-radius: 14px; margin-bottom: 28px; border: 1px solid var(--border);" />
            <div style="font-size: 16.5px; line-height: 1.85; white-space: pre-line; color: var(--ink);">
                {{ post.content }}
            </div>
        </template>
    </article>
</template>
