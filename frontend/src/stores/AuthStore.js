import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
    const token = ref(null);
    const user = ref(null);

    const isLoggedIn = computed(() => token.value !== null);
    const isAdmin = computed(() => user.value?.role === 'admin');

    async function login(credentials) {
        const response = await api.post('/api/auth/login', credentials);
        token.value = response.data.token;
        user.value = response.data.user;
    }

    async function register(payload) {
        const response = await api.post('/api/auth/register', payload);
        token.value = response.data.token;
        user.value = response.data.user;
    }

    async function logout() {
        try {
            await api.post('/api/auth/logout');
        } catch {
        } finally {
            token.value = null;
            user.value = null;
        }
    }

    return { token, user, isLoggedIn, isAdmin, login, register, logout }
}, { persist: { pick: ['token', 'user'] } })