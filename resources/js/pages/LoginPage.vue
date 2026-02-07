<template>
    <AppLayout>
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold text-center mb-8">{{ t('Login') }}</h1>

            <form @submit.prevent="handleLogin" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium mb-2">{{ t('Email') }}</label>
                    <input id="email" v-model="form.email" type="email" required
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-2">{{ t('Password') }}</label>
                    <input id="password" v-model="form.password" type="password" required
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100" />
                </div>

                <div v-if="error" class="text-red-600 text-sm">{{ error }}</div>

                <button type="submit" :disabled="loading"
                    class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
                    id="login-submit-button">
                    {{ loading ? 'Loading...' : t('Login') }}
                </button>
            </form>

            <p class="mt-4 text-center text-sm">
                Don't have an account?
                <router-link to="/register" class="text-blue-600 hover:underline">{{ t('Register') }}</router-link>
            </p>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { useAuthStore } from '@/stores/auth';
import api from '@/services/api';

const { t } = useI18n();
const router = useRouter();
const authStore = useAuthStore();

const form = ref({ email: '', password: '' });
const loading = ref(false);
const error = ref('');

const handleLogin = async () => {
    loading.value = true;
    error.value = '';

    try {
        const { data } = await api.post('/auth/login', form.value);
        authStore.setToken(data.access_token);
        await authStore.fetchUser();
        router.push('/products');
    } catch (err: any) {
        error.value = err.response?.data?.message || 'Login failed';
    } finally {
        loading.value = false;
    }
};
</script>
