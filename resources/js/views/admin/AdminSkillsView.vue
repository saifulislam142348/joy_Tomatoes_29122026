<script setup>
import { ref, onMounted } from 'vue';
import { Plus, Pencil, Trash2, Check, X } from 'lucide-vue-next';
import api from '@/services/api';
import { useToast } from '@/stores/toast';

const toast = useToast();
const skills = ref([]);
const loading = ref(true);

const form = ref({ name: '', group: 'Backend', proficiency: 90 });
const editingId = ref(null);
const saving = ref(false);

async function loadSkills() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/skills');
        skills.value = data.data || [];
    } catch {
        toast.error('Failed to load skills.');
    } finally {
        loading.value = false;
    }
}

function startEdit(skill) {
    editingId.value = skill.id;
    form.value = {
        name: skill.name,
        group: skill.group,
        proficiency: skill.proficiency,
    };
}

function resetForm() {
    editingId.value = null;
    form.value = { name: '', group: 'Backend', proficiency: 90 };
}

async function saveSkill() {
    saving.value = true;
    try {
        if (editingId.value) {
            await api.put(`/admin/skills/${editingId.value}`, form.value);
            toast.success('Skill updated.');
        } else {
            await api.post('/admin/skills', form.value);
            toast.success('Skill added.');
        }
        resetForm();
        await loadSkills();
    } catch {
        toast.error('Could not save skill.');
    } finally {
        saving.value = false;
    }
}

async function deleteSkill(skill) {
    if (!window.confirm(`Delete "${skill.name}"?`)) return;
    try {
        await api.delete(`/admin/skills/${skill.id}`);
        toast.success('Skill removed.');
        await loadSkills();
    } catch {
        toast.error('Could not remove skill.');
    }
}

onMounted(loadSkills);
</script>

<template>
    <div class="admin-two-col">
        <section class="admin-panel-card">
            <div class="admin-panel-header">
                <h3>Skills &amp; Capabilities</h3>
                <span class="mono-label">{{ skills.length }} entries</span>
            </div>

            <div v-if="loading" class="empty-state">Loading skills…</div>
            <div v-else-if="skills.length === 0" class="empty-state">No skills added yet.</div>
            <div v-else class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Skill</th>
                            <th>Group</th>
                            <th>Proficiency</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="skill in skills" :key="skill.id">
                            <td style="font-weight: 500;">{{ skill.name }}</td>
                            <td><span class="badge badge-neutral">{{ skill.group }}</span></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px; min-width: 110px;">
                                    <div class="skill-track" style="flex: 1;">
                                        <div class="skill-fill" :style="{ width: `${skill.proficiency}%` }"></div>
                                    </div>
                                    <span class="mono-label">{{ skill.proficiency }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <button type="button" class="btn btn-ghost btn-icon" @click="startEdit(skill)">
                                        <Pencil :size="15" />
                                    </button>
                                    <button type="button" class="btn btn-danger btn-icon" @click="deleteSkill(skill)">
                                        <Trash2 :size="15" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-panel-card" style="height: fit-content;">
            <div class="admin-panel-header">
                <h3>{{ editingId ? 'Edit Skill' : 'Add Skill' }}</h3>
                <button v-if="editingId" type="button" class="btn btn-ghost btn-icon" @click="resetForm">
                    <X :size="16" />
                </button>
            </div>

            <form class="form-stack" style="padding: 22px;" @submit.prevent="saveSkill">
                <div class="field">
                    <label for="skill-name">Skill Name</label>
                    <input id="skill-name" v-model="form.name" type="text" class="input" placeholder="Laravel 13 & Queues" required />
                </div>

                <div class="field">
                    <label for="skill-group">Group</label>
                    <select id="skill-group" v-model="form.group" class="select">
                        <option>Backend</option>
                        <option>Frontend</option>
                        <option>Data &amp; Ops</option>
                        <option>Design</option>
                    </select>
                </div>

                <div class="field">
                    <label for="skill-pct">Proficiency ({{ form.proficiency }}%)</label>
                    <input id="skill-pct" v-model.number="form.proficiency" type="range" min="10" max="100" />
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary" :disabled="saving">
                        <component :is="editingId ? Check : Plus" :size="15" />
                        <span>{{ editingId ? 'Update Skill' : 'Add Skill' }}</span>
                    </button>
                    <button v-if="editingId" type="button" class="btn btn-outline" @click="resetForm">Cancel</button>
                </div>
            </form>
        </section>
    </div>
</template>
