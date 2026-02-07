<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold mb-8">{{ t('Settings') }}</h1>

            <div v-if="loading" class="text-center py-12">Loading...</div>

            <div v-else class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">{{ t('Low Stock Threshold') }}</label>
                    <input v-model.number="threshold" type="number" min="1"
                        class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                        id="low-stock-threshold-input" />
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">
                        Products with stock at or below this number will trigger low stock notifications.
                    </p>
                </div>

                <button @click="saveSetting" :disabled="saving"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
                    id="save-settings-button">
                    {{ saving ? 'Saving...' : t('Save') }}
                </button>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import api from '@/services/api';

const { t } = useI18n();
const threshold = ref(5);
const loading = ref(false);
const saving = ref(false);

onMounted(async () => {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/settings');
        const setting = data.data.find((s: any) => s.key === 'low_stock_threshold');
        if (setting) {
            threshold.value = parseInt(setting.value);
        }
    } finally {
        loading.value = false;
    }
});

const saveSetting = async () => {
    saving.value = true;
    try {
        await api.put('/admin/settings/low_stock_threshold', { value: threshold.value.toString() });
        alert('Settings saved!');
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to save settings');
    } finally {
        saving.value = false;
    }
};
</script>
