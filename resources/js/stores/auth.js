import { reactive, computed } from 'vue';
import api from '@/services/api';

const state = reactive({
    token: localStorage.getItem('joy_admin_token') || '',
    user: (() => {
        try {
            return JSON.parse(localStorage.getItem('joy_admin_user') || 'null');
        } catch {
            return null;
        }
    })(),
    checked: false,
});

export function useAuth() {
    const isAuthenticated = computed(() => Boolean(state.token && state.user));

    async function login(email, password) {
        const { data } = await api.post('/auth/login', { email, password });
        state.token = data.token;
        state.user = data.user;
        state.checked = true;
        localStorage.setItem('joy_admin_token', data.token);
        localStorage.setItem('joy_admin_user', JSON.stringify(data.user));
        return data.user;
    }

    async function fetchMe() {
        if (!state.token) {
            state.checked = true;
            return null;
        }
        try {
            const { data } = await api.get('/auth/me');
            state.user = data.user;
            state.checked = true;
            localStorage.setItem('joy_admin_user', JSON.stringify(data.user));
            return data.user;
        } catch {
            clearSession();
            return null;
        }
    }

    async function logout() {
        try {
            if (state.token) {
                await api.post('/auth/logout');
            }
        } catch {
            // Always clear client session even if token is already expired
        }
        clearSession();
    }

    function clearSession() {
        state.token = '';
        state.user = null;
        state.checked = true;
        localStorage.removeItem('joy_admin_token');
        localStorage.removeItem('joy_admin_user');
    }

    return {
        state,
        isAuthenticated,
        login,
        fetchMe,
        logout,
        clearSession,
    };
}
