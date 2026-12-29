<script setup>
import { ref, watch, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowLeft, ArrowUpRight, ExternalLink, Github } from 'lucide-vue-next';
import api from '@/services/api';

const route = useRoute();
const project = ref(null);
const related = ref([]);
const loading = ref(true);
const notFound = ref(false);

async function fetchProject(slug) {
    loading.value = true;
    notFound.value = false;
    try {
        const { data } = await api.get(`/projects/${slug}`);
        project.value = data.data;
        related.value = data.related || [];
        document.title = `${project.value.title} — Joy Studio`;
    } catch {
        notFound.value = true;
    } finally {
        loading.value = false;
    }
}

watch(() => route.params.slug, (slug) => {
    if (slug) fetchProject(slug);
});

onMounted(() => fetchProject(route.params.slug));
</script>

<template>
    <div>
        <header class="site-header">
            <div class="container site-header-inner">
                <router-link to="/" class="brand-mark">
                    <span class="brand-dot" aria-hidden="true"></span>
                    <span>Joy Studio</span>
                </router-link>
                <nav class="site-nav">
                    <router-link to="/">Portfolio</router-link>
                    <router-link to="/admin" class="btn btn-outline btn-sm">Admin</router-link>
                </nav>
            </div>
        </header>

        <main class="container">
            <div v-if="loading" class="empty-state" style="padding: 96px 0;">Loading case study…</div>

            <div v-else-if="notFound" class="empty-state" style="padding: 96px 0;">
                <h2 class="section-title" style="margin-bottom: 16px;">Project not found</h2>
                <router-link to="/" class="btn btn-primary">Return Home</router-link>
            </div>

            <template v-else-if="project">
                <div class="detail-hero">
                    <router-link to="/" class="detail-back">
                        <ArrowLeft :size="15" />
                        Back to all work
                    </router-link>
                    <p class="mono-label">{{ project.category }} · {{ project.year || '2026' }}</p>
                    <h1 class="detail-title">{{ project.title }}</h1>
                    <p class="detail-summary">{{ project.summary }}</p>

                    <div class="detail-media">
                        <img
                            :src="project.image_url || '/images/project-ecommerce.jpg'"
                            :alt="project.title"
                        />
                    </div>
                </div>

                <div class="detail-content-grid">
                    <div>
                        <p class="mono-label" style="margin-bottom: 14px;">Overview</p>
                        <div class="detail-prose">{{ project.description || project.summary }}</div>
                    </div>

                    <aside class="detail-sidebar">
                        <div class="detail-meta-block">
                            <span class="mono-label">Client</span>
                            <strong>{{ project.client || 'Independent Studio' }}</strong>
                        </div>
                        <div class="detail-meta-block">
                            <span class="mono-label">Year</span>
                            <strong>{{ project.year || '2026' }}</strong>
                        </div>
                        <div class="detail-meta-block">
                            <span class="mono-label">Category</span>
                            <strong>{{ project.category }}</strong>
                        </div>
                        <div v-if="project.tech_stack?.length" class="detail-meta-block">
                            <span class="mono-label" style="margin-bottom: 6px;">Stack</span>
                            <div class="project-tags" style="margin-top: 0; padding-top: 0;">
                                <span v-for="tech in project.tech_stack" :key="tech" class="tag">{{ tech }}</span>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 4px;">
                            <a
                                v-if="project.live_url"
                                :href="project.live_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary"
                            >
                                <ExternalLink :size="15" />
                                Visit Live Site
                            </a>
                            <a
                                v-if="project.repo_url"
                                :href="project.repo_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-outline"
                            >
                                <Github :size="15" />
                                Source Repository
                            </a>
                        </div>
                    </aside>
                </div>

                <section v-if="related.length" style="padding: 56px 0 72px;">
                    <div class="section-header" style="margin-bottom: 28px;">
                        <div>
                            <p class="mono-label">Continue Reading</p>
                            <h2 class="section-title" style="font-size: 2rem;">More Selected Work</h2>
                        </div>
                    </div>
                    <div class="projects-grid">
                        <router-link
                            v-for="item in related"
                            :key="item.id"
                            :to="`/projects/${item.slug}`"
                            class="project-card"
                        >
                            <div class="project-media">
                                <img :src="item.image_url || '/images/project-ecommerce.jpg'" :alt="item.title" />
                            </div>
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="mono-label">{{ item.category }}</span>
                                    <span class="mono-label">{{ item.year || '2026' }}</span>
                                </div>
                                <h3 class="project-title">{{ item.title }}</h3>
                                <span class="project-link-row">
                                    View Case Study
                                    <ArrowUpRight :size="15" />
                                </span>
                            </div>
                        </router-link>
                    </div>
                </section>
            </template>
        </main>
    </div>
</template>
