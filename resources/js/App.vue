<script setup>
import { useToast } from '@/stores/toast';
const { toasts } = useToast();
</script>

<template>
    <router-view />
    <div v-if="toasts.length" class="toast-container" role="status" aria-live="polite">
        <div
            v-for="item in toasts"
            :key="item.id"
            class="toast"
            :class="{ error: item.type === 'error' }"
        >
            {{ item.message }}
        </div>
    </div>
</template>
