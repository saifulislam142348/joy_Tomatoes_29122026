<script setup>
import { ref, onMounted } from 'vue';
import api from '@/services/api';

const posts = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/store/blogs');
        posts.value = data.data || [];
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span style="display:block;font-size:12.5px;font-weight:700;color:var(--joy-red);margin-bottom:4px;">রেসিপি ও নিউজ</span>
                    <h1 class="section-title">JOY ব্লগ ও কিচেন গাইড</h1>
                </div>
            </div>

            <div v-if="loading" class="empty-state">লোড হচ্ছে…</div>
            <div v-else class="blog-grid">
                <router-link v-for="post in posts" :key="post.id" :to="`/blog/${post.slug}`" class="blog-card">
                    <img :src="post.cover_image || '/images/joy/blog-chicken.jpg'" :alt="post.title" class="blog-cover" />
                    <div class="blog-body">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span class="badge badge-red">{{ post.category }}</span>
                            <span class="subtle" style="font-size: 12px;">{{ post.read_time }}</span>
                        </div>
                        <h3>{{ post.title }}</h3>
                        <p>{{ post.excerpt }}</p>
                    </div>
                </router-link>
            </div>
        </div>
    </section>
</template>
