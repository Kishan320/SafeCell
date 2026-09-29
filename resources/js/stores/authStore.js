import { defineStore } from 'pinia';
import authService from '../services/authService';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('safecell_user') || 'null'),
        token: localStorage.getItem('safecell_token') || null,
        loading: false,
        error: null,
    }),
    getters: {
        isAuthenticated: (state) => !!state.token && !!state.user,
        isAdmin: (state) => state.user?.role === 'admin',
        userName: (state) => state.user?.name || '',
        userEmail: (state) => state.user?.email || '',
    },
    actions: {
        async login(credentials) {
            this.loading = true;
            this.error = null;
            try {
                const res = await authService.login(credentials);
                if (res.success && res.data) {
                    this.token = res.data.token;
                    this.user = res.data.user;
                    localStorage.setItem('safecell_token', this.token);
                    localStorage.setItem('safecell_user', JSON.stringify(this.user));
                    return { success: true, user: this.user };
                }
                return { success: false, message: res.message };
            } catch (err) {
                this.error = err.response?.data?.message || 'Login failed. Please check your credentials.';
                return { success: false, message: this.error };
            } finally {
                this.loading = false;
            }
        },
        async register(payload) {
            this.loading = true;
            this.error = null;
            try {
                const res = await authService.register(payload);
                if (res.success && res.data) {
                    this.token = res.data.token;
                    this.user = res.data.user;
                    localStorage.setItem('safecell_token', this.token);
                    localStorage.setItem('safecell_user', JSON.stringify(this.user));
                    return { success: true, user: this.user };
                }
                return { success: false, message: res.message };
            } catch (err) {
                const errors = err.response?.data?.errors;
                const message = err.response?.data?.message || 'Registration failed.';
                return { success: false, message, errors };
            } finally {
                this.loading = false;
            }
        },
        async fetchUser() {
            if (!this.token) return;
            try {
                const res = await authService.getUser();
                if (res.success && res.data) {
                    this.user = res.data;
                    localStorage.setItem('safecell_user', JSON.stringify(this.user));
                }
            } catch (err) {
                if (err.response?.status === 401) {
                    this.logout();
                }
            }
        },
        async logout() {
            try {
                if (this.token) {
                    await authService.logout().catch(() => {});
                }
            } finally {
                this.user = null;
                this.token = null;
                localStorage.removeItem('safecell_token');
                localStorage.removeItem('safecell_user');
            }
        },
    },
});
