import { defineStore } from 'pinia';
import api from '@/services/api';
import type { User } from '@/types';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    token: localStorage.getItem('auth_token'),
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
  },
  actions: {
    async fetchUser() {
      if (!this.token) return;
      try {
        const { data } = await api.get('/auth/user');
        this.user = data.data;
      } catch (error) {
        this.logout();
      }
    },
    setToken(token: string) {
      this.token = token;
      localStorage.setItem('auth_token', token);
    },
    logout() {
      this.user = null;
      this.token = null;
      localStorage.removeItem('auth_token');
    },
  },
});
