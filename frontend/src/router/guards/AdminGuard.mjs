import { useAuthStore } from '@stores/AuthStore.js'

export function requireAdmin(to) {
    if (!to.meta.requiresAdmin) return true;

    const auth = useAuthStore();
    if (!auth.isLoggedIn) {
        return '/bejelentkezes';
    }
    if (!auth.isAdmin) {
        return '/';
    }

    return true;
}