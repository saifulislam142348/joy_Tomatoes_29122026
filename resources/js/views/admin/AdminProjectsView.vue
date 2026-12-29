<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, X, Upload, ExternalLink } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const projects = ref([]);
const loading = ref(true);

const modalOpen = ref(false);
const editingId = ref(null);
const saving = ref(false);
const uploading = ref(false);
const formErrors = ref({});
const techInput = ref('');

const defaultForm = () => ({
    title: '',
    slug: '',
    category: 'Web Application',
    summary: '',
    description: '',
    client: '',
    year: new Date().getFullYear().toString(),
    image_url: '/images/project-ecommerce.jpg',
    live_url: '',
    repo_url: '',
    featured: false,
    status: 'published',
    sort_order: 0,
});

const form = ref(defaultForm());

async function loadProjects() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/projects');
        projects.value = data.data || [];
    } catch {
        toast.error('Failed to load projects.');
    } finally {
        loading.value = false;
    }
}

function openCreate() {
    editingId.value = null;
    form.value = defaultForm();
    form.value.sort_order = projects.value.length + 1;
    techInput.value = 'Laravel 13, Vue 3, MySQL';
    formErrors.value = {};
    modalOpen.value = true;
}

function openEdit(project) {
    editingId.value = project.id;
    form.value = {
        title: project.title,
        slug: project.slug,
        category: project.category,
        summary: project.summary,
        description: project.description || '',
        client: project.client || '',
        year: project.year || '',
        image_url: project.image_url || '',
        live_url: project.live_url || '',
        repo_url: project.repo_url || '',
        featured: Boolean(project.featured),
        status: project.status,
        sort_order: project.sort_order ?? 0,
    };
    techInput.value = (project.tech_stack || []).join(', ');
    formErrors.value = {};
    modalOpen.value = true;
}

async function handleImageUpload(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    uploading.value = true;
    const payload = new FormData();
    payload.append('image', file);
    try {
        const { data } = await api.post('/admin/upload', payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        form.value.image_url = data.url;
        toast.success('Image uploaded.');
    } catch (err) {
        toast.error(err.response?.data?.message || 'Image upload failed.');
    } finally {
        uploading.value = false;
        event.target.value = '';
    }
}

async function saveProject() {
    saving.value = true;
    formErrors.value = {};
    const payload = {
        ...form.value,
        tech_stack: techInput.value
            .split(',')
            .map((s) => s.trim())
            .filter(Boolean),
    };

    try {
        if (editingId.value) {
            await api.put(`/admin/projects/${editingId.value}`, payload);
            toast.success('Project updated.');
        } else {
            await api.post('/admin/projects', payload);
            toast.success('Project created.');
        }
        modalOpen.value = false;
        await loadProjects();
    } catch (err) {
        if (err.response?.status === 422) {
            formErrors.value = err.response.data.errors || {};
        } else {
            toast.error('Could not save project.');
        }
    } finally {
        saving.value = false;
    }
}

async function deleteProject(project) {
    if (!window.confirm(`Delete "${project.title}"? This action cannot be undone.`)) return;
    try {
        await api.delete(`/admin/projects/${project.id}`);
        toast.success('Project deleted.');
        await loadProjects();
    } catch {
        toast.error('Could not delete project.');
    }
}

onMounted(loadProjects);
</script>

<template>
    <div>
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <div>
                    <h3>Portfolio Projects</h3>
                    <p style="font-size: 13px; color: var(--ink-subtle);">
                        Create, edit, publish, and order items shown on the public frontend.
                    </p>
                </div>
                <button type="button" class="btn btn-accent" @click="openCreate">
                    <Plus :size="16" />
                    New Project
                </button>
            </div>

            <div v-if="loading" class="empty-state">Loading projects…</div>
            <div v-else-if="projects.length === 0" class="empty-state">No projects yet. Click "New Project" to create one.</div>
            <div v-else class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="project in projects" :key="project.id">
                            <td>
                                <div class="table-project-cell">
                                    <img
                                        :src="project.image_url || '/images/project-ecommerce.jpg'"
                                        :alt="project.title"
                                        class="thumb-sm"
                                    />
                                    <div>
                                        <div style="font-weight: 500;">{{ project.title }}</div>
                                        <div class="mono-label">{{ project.client || project.slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ project.category }}</td>
                            <td class="mono-label">{{ project.year || '—' }}</td>
                            <td>
                                <span class="badge" :class="project.status === 'published' ? 'badge-sage' : 'badge-amber'">
                                    {{ project.status }}
                                </span>
                            </td>
                            <td>
                                <span v-if="project.featured" class="badge badge-accent">Featured</span>
                                <span v-else class="mono-label">—</span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <router-link
                                        v-if="project.status === 'published'"
                                        :to="`/projects/${project.slug}`"
                                        target="_blank"
                                        class="btn btn-ghost btn-icon"
                                        title="View live"
                                    >
                                        <ExternalLink :size="15" />
                                    </router-link>
                                    <button type="button" class="btn btn-ghost btn-icon" title="Edit" @click="openEdit(project)">
                                        <Pencil :size="15" />
                                    </button>
                                    <button type="button" class="btn btn-danger btn-icon" title="Delete" @click="deleteProject(project)">
                                        <Trash2 :size="15" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Create/Edit Modal -->
        <div v-if="modalOpen" class="modal-backdrop" @click.self="modalOpen = false">
            <div class="modal-dialog" role="dialog" aria-modal="true">
                <div class="modal-header">
                    <h3>{{ editingId ? 'Edit Project' : 'New Project' }}</h3>
                    <button type="button" class="btn btn-ghost btn-icon" @click="modalOpen = false">
                        <X :size="18" />
                    </button>
                </div>

                <form @submit.prevent="saveProject" style="display: contents;">
                    <div class="modal-body">
                        <div class="form-row">
                            <div class="field">
                                <label for="proj-title">Title</label>
                                <input id="proj-title" v-model="form.title" type="text" class="input" required />
                                <span v-if="formErrors.title" class="field-error">{{ formErrors.title[0] }}</span>
                            </div>
                            <div class="field">
                                <label for="proj-slug">Slug (optional)</label>
                                <input id="proj-slug" v-model="form.slug" type="text" class="input" placeholder="auto-generated" />
                                <span v-if="formErrors.slug" class="field-error">{{ formErrors.slug[0] }}</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="proj-category">Category</label>
                                <select id="proj-category" v-model="form.category" class="select">
                                    <option>Web Application</option>
                                    <option>E-Commerce</option>
                                    <option>UI/UX Design</option>
                                    <option>Branding</option>
                                    <option>Mobile App</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="proj-client">Client</label>
                                <input id="proj-client" v-model="form.client" type="text" class="input" placeholder="Client name" />
                            </div>
                        </div>

                        <div class="field">
                            <label for="proj-summary">Short Summary</label>
                            <textarea id="proj-summary" v-model="form.summary" class="textarea" style="min-height: 76px;" required></textarea>
                            <span v-if="formErrors.summary" class="field-error">{{ formErrors.summary[0] }}</span>
                        </div>

                        <div class="field">
                            <label for="proj-description">Full Case Study Narrative</label>
                            <textarea id="proj-description" v-model="form.description" class="textarea" style="min-height: 110px;"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="proj-image">Cover Image URL</label>
                                <input id="proj-image" v-model="form.image_url" type="text" class="input" placeholder="/images/..." />
                            </div>
                            <div class="field">
                                <label>Upload Image File</label>
                                <label class="btn btn-outline" style="cursor: pointer; width: fit-content;">
                                    <Upload :size="15" />
                                    <span>{{ uploading ? 'Uploading…' : 'Choose Image' }}</span>
                                    <input type="file" accept="image/*" style="display: none;" @change="handleImageUpload" />
                                </label>
                            </div>
                        </div>

                        <div class="field">
                            <label for="proj-tech">Tech Stack (comma separated)</label>
                            <input id="proj-tech" v-model="techInput" type="text" class="input" placeholder="Laravel 13, Vue 3, MySQL" />
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="proj-live">Live URL</label>
                                <input id="proj-live" v-model="form.live_url" type="text" class="input" placeholder="https://..." />
                            </div>
                            <div class="field">
                                <label for="proj-repo">Repository URL</label>
                                <input id="proj-repo" v-model="form.repo_url" type="text" class="input" placeholder="https://github.com/..." />
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="proj-status">Status</label>
                                <select id="proj-status" v-model="form.status" class="select">
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="field">
                                    <label for="proj-year">Year</label>
                                    <input id="proj-year" v-model="form.year" type="text" class="input" />
                                </div>
                                <div class="field">
                                    <label for="proj-order">Order</label>
                                    <input id="proj-order" v-model.number="form.sort_order" type="number" class="input" min="0" />
                                </div>
                            </div>
                        </div>

                        <label class="checkbox-row">
                            <input v-model="form.featured" type="checkbox" />
                            <span>Mark as featured project</span>
                        </label>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline" @click="modalOpen = false">Cancel</button>
                        <button type="submit" class="btn btn-primary" :disabled="saving">
                            {{ saving ? 'Saving…' : (editingId ? 'Save Changes' : 'Create Project') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
