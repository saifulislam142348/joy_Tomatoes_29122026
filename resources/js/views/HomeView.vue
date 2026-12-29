<script setup>
import { ref, computed, onMounted } from 'vue';
import { ArrowUpRight, Mail, MapPin, Send, Lock, Github, Linkedin } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const loading = ref(true);
const settings = ref({});
const projects = ref([]);
const skills = ref([]);
const categories = ref([]);
const activeCategory = ref('All');

const contactForm = ref({
    name: '',
    email: '',
    subject: '',
    message: '',
});
const contactErrors = ref({});
const submitting = ref(false);
const submittedSuccess = ref(false);

const filteredProjects = computed(() => {
    if (activeCategory.value === 'All') {
        return projects.value;
    }
    return projects.value.filter((p) => p.category === activeCategory.value);
});

const groupedSkills = computed(() => {
    const groups = {};
    for (const skill of skills.value) {
        if (!groups[skill.group]) {
            groups[skill.group] = [];
        }
        groups[skill.group].push(skill);
    }
    return groups;
});

async function loadPortfolio() {
    try {
        const { data } = await api.get('/portfolio');
        settings.value = data.settings || {};
        projects.value = data.projects || [];
        skills.value = data.skills || [];
        categories.value = ['All', ...(data.categories || [])];
        if (settings.value.brand_name) {
            document.title = `${settings.value.brand_name} — Full-Stack Engineering & Digital Design`;
        }
    } catch {
        toast.error('Could not load portfolio data.');
    } finally {
        loading.value = false;
    }
}

async function submitContact() {
    contactErrors.value = {};
    submitting.value = true;
    submittedSuccess.value = false;
    try {
        await api.post('/contact', contactForm.value);
        submittedSuccess.value = true;
        contactForm.value = { name: '', email: '', subject: '', message: '' };
        toast.success('Inquiry sent successfully.');
    } catch (err) {
        if (err.response?.status === 422 && err.response?.data?.errors) {
            contactErrors.value = err.response.data.errors;
        } else {
            toast.error(err.response?.data?.message || 'Unable to send message right now.');
        }
    } finally {
        submitting.value = false;
    }
}

onMounted(loadPortfolio);
</script>

<template>
    <div>
        <!-- Header -->
        <header class="site-header">
            <div class="container site-header-inner">
                <router-link to="/" class="brand-mark">
                    <span class="brand-dot" aria-hidden="true"></span>
                    <span>{{ settings.brand_name || 'Joy Studio' }}</span>
                </router-link>

                <nav class="site-nav" aria-label="Primary Navigation">
                    <a href="#work" class="nav-hide-mobile">Selected Work</a>
                    <a href="#about" class="nav-hide-mobile">Capabilities</a>
                    <a href="#contact">Contact</a>
                    <router-link to="/admin" class="btn btn-outline btn-sm">
                        <Lock :size="14" />
                        <span>Admin</span>
                    </router-link>
                </nav>
            </div>
        </header>

        <main>
            <!-- Hero -->
            <section class="hero">
                <div class="container hero-grid">
                    <div>
                        <p class="mono-label hero-eyebrow">
                            {{ settings.hero_eyebrow || 'Full-Stack Engineering & Digital Design' }}
                        </p>
                        <h1 class="hero-title">
                            {{ settings.hero_title || 'Thoughtful web products built with precision and craft.' }}
                        </h1>
                        <p class="hero-subtitle">
                            {{ settings.hero_subtitle || 'Independent developer crafting fast Laravel applications, Vue.js interfaces, and enduring brand systems.' }}
                        </p>
                        <div class="hero-actions">
                            <a href="#work" class="btn btn-primary">
                                Explore Selected Work
                                <ArrowUpRight :size="16" />
                            </a>
                            <a href="#contact" class="btn btn-outline">Start a Conversation</a>
                        </div>
                    </div>

                    <div>
                        <div class="hero-visual-frame">
                            <img src="/images/studio-workspace.jpg" alt="Minimalist sunlit developer workspace" />
                        </div>
                        <div class="hero-caption">
                            <span class="mono-label">{{ settings.location || 'Dhaka, Bangladesh' }}</span>
                            <span class="mono-label">{{ settings.availability || 'Available for Q1 2027' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Metrics Strip -->
            <section aria-label="Practice Highlights">
                <div class="container metrics-strip">
                    <div class="metric-cell">
                        <span class="metric-value">{{ settings.years_experience || '6+' }}</span>
                        <span class="metric-label">Years building for the web</span>
                    </div>
                    <div class="metric-cell">
                        <span class="metric-value">{{ settings.projects_delivered || '38+' }}</span>
                        <span class="metric-label">Shipped production projects</span>
                    </div>
                    <div class="metric-cell">
                        <span class="metric-value">{{ settings.client_satisfaction || '100%' }}</span>
                        <span class="metric-label">On-time delivery record</span>
                    </div>
                    <div class="metric-cell">
                        <span class="metric-value">Laravel 13</span>
                        <span class="metric-label">PHP 8.4 · Vue 3 · MySQL</span>
                    </div>
                </div>
            </section>

            <!-- Selected Works -->
            <section id="work" class="section">
                <div class="container">
                    <div class="section-header">
                        <div>
                            <p class="mono-label">Portfolio Index</p>
                            <h2 class="section-title">Selected Work</h2>
                        </div>

                        <div class="filter-tabs" role="tablist" aria-label="Filter projects by category">
                            <button
                                v-for="category in categories"
                                :key="category"
                                type="button"
                                class="filter-tab"
                                :class="{ active: activeCategory === category }"
                                @click="activeCategory = category"
                            >
                                {{ category }}
                            </button>
                        </div>
                    </div>

                    <div v-if="loading" class="empty-state">Loading selected works…</div>

                    <div v-else-if="filteredProjects.length === 0" class="empty-state">
                        No projects found in this category yet.
                    </div>

                    <div v-else class="projects-grid">
                        <router-link
                            v-for="(project, index) in filteredProjects"
                            :key="project.id"
                            :to="`/projects/${project.slug}`"
                            class="project-card"
                            :class="{ 'project-card-featured': index === 0 && activeCategory === 'All' }"
                        >
                            <div class="project-media">
                                <img
                                    :src="project.image_url || '/images/project-ecommerce.jpg'"
                                    :alt="project.title"
                                />
                            </div>
                            <div class="project-body">
                                <div class="project-meta">
                                    <span class="mono-label">{{ project.category }}</span>
                                    <span class="mono-label">{{ project.year || '2026' }}</span>
                                </div>
                                <h3 class="project-title">{{ project.title }}</h3>
                                <p class="project-summary">{{ project.summary }}</p>

                                <div v-if="project.tech_stack?.length" class="project-tags">
                                    <span v-for="tech in project.tech_stack.slice(0, 4)" :key="tech" class="tag">
                                        {{ tech }}
                                    </span>
                                </div>

                                <span class="project-link-row">
                                    View Case Study
                                    <ArrowUpRight :size="15" />
                                </span>
                            </div>
                        </router-link>
                    </div>
                </div>
            </section>

            <!-- About & Capabilities -->
            <section id="about" class="section">
                <div class="container about-grid">
                    <div>
                        <p class="mono-label">About &amp; Approach</p>
                        <h2 class="section-title">{{ settings.about_title || 'Quiet software engineered to last.' }}</h2>
                        <p class="about-copy">
                            {{ settings.about_body }}
                        </p>
                        <div class="hero-actions" style="margin-top: 28px;">
                            <a
                                v-if="settings.github_url"
                                :href="settings.github_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-outline btn-sm"
                            >
                                <Github :size="15" />
                                GitHub
                            </a>
                            <a
                                v-if="settings.linkedin_url"
                                :href="settings.linkedin_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-outline btn-sm"
                            >
                                <Linkedin :size="15" />
                                LinkedIn
                            </a>
                        </div>
                    </div>

                    <div class="skills-groups">
                        <div v-for="(items, group) in groupedSkills" :key="group" class="skill-group">
                            <div class="skill-group-title">
                                <span class="mono-label">{{ group }}</span>
                                <span class="mono-label">{{ items.length }} core</span>
                            </div>
                            <div v-for="skill in items" :key="skill.id" class="skill-item">
                                <span class="skill-name">{{ skill.name }}</span>
                                <span class="skill-pct">{{ skill.proficiency }}%</span>
                                <div class="skill-track">
                                    <div class="skill-fill" :style="{ width: `${skill.proficiency}%` }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Contact -->
            <section id="contact" class="section">
                <div class="container contact-grid">
                    <div>
                        <p class="mono-label">Get in Touch</p>
                        <h2 class="section-title">Have a project in mind?</h2>
                        <p class="about-copy">
                            Share a brief note about your product, timeline, or technical goals. Every inquiry saves directly to the MySQL inbox and appears inside the admin panel.
                        </p>

                        <div class="contact-info-list">
                            <div class="contact-info-item">
                                <Mail :size="17" />
                                <span>{{ settings.contact_email || 'hello@joystudio.dev' }}</span>
                            </div>
                            <div class="contact-info-item">
                                <MapPin :size="17" />
                                <span>{{ settings.location || 'Dhaka, Bangladesh' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="contact-card">
                        <div v-if="submittedSuccess" class="badge badge-sage" style="margin-bottom: 16px; padding: 8px 14px;">
                            Message received — thank you for reaching out!
                        </div>

                        <form class="form-stack" @submit.prevent="submitContact">
                            <div class="form-row">
                                <div class="field">
                                    <label for="contact-name">Your name</label>
                                    <input
                                        id="contact-name"
                                        v-model="contactForm.name"
                                        type="text"
                                        class="input"
                                        placeholder="Nadia Rahman"
                                        required
                                    />
                                    <span v-if="contactErrors.name" class="field-error">{{ contactErrors.name[0] }}</span>
                                </div>

                                <div class="field">
                                    <label for="contact-email">Email address</label>
                                    <input
                                        id="contact-email"
                                        v-model="contactForm.email"
                                        type="email"
                                        class="input"
                                        placeholder="nadia@company.com"
                                        required
                                    />
                                    <span v-if="contactErrors.email" class="field-error">{{ contactErrors.email[0] }}</span>
                                </div>
                            </div>

                            <div class="field">
                                <label for="contact-subject">Subject</label>
                                <input
                                    id="contact-subject"
                                    v-model="contactForm.subject"
                                    type="text"
                                    class="input"
                                    placeholder="New web application build"
                                />
                            </div>

                            <div class="field">
                                <label for="contact-message">Message</label>
                                <textarea
                                    id="contact-message"
                                    v-model="contactForm.message"
                                    class="textarea"
                                    placeholder="Tell me a little about the project scope and timeline…"
                                    required
                                ></textarea>
                                <span v-if="contactErrors.message" class="field-error">{{ contactErrors.message[0] }}</span>
                            </div>

                            <div style="padding-top: 4px;">
                                <button type="submit" class="btn btn-accent" :disabled="submitting">
                                    <Send :size="15" />
                                    <span>{{ submitting ? 'Sending…' : 'Send Inquiry' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container site-footer-inner">
                <span>© {{ new Date().getFullYear() }} {{ settings.brand_name || 'Joy Studio' }}. Powered by Laravel 13, PHP 8.4, Vue 3 &amp; MySQL.</span>
                <div class="footer-links">
                    <a href="#work">Work</a>
                    <a href="#about">Capabilities</a>
                    <router-link to="/admin">Admin Panel</router-link>
                </div>
            </div>
        </footer>
    </div>
</template>
