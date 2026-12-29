import { reactive } from 'vue';

const toasts = reactive([]);
let nextId = 1;

export function useToast() {
    function show(message, type = 'success') {
        const id = nextId++;
        toasts.push({ id, message, type });
        setTimeout(() => {
            const idx = toasts.findIndex((t) => t.id === id);
            if (idx !== -1) {
                toasts.splice(idx, 1);
            }
        }, 3200);
    }

    return {
        toasts,
        success: (msg) => show(msg, 'success'),
        error: (msg) => show(msg, 'error'),
    };
}
