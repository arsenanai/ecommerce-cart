<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold mb-8">{{ t('Dashboard') }}</h1>

            <div v-if="loading" class="text-center py-12">Loading...</div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Total Sales</p>
                    <p class="text-3xl font-bold text-blue-600">${{ stats.totalSales?.toFixed(2) }}</p>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Total Orders</p>
                    <p class="text-3xl font-bold text-blue-600">{{ stats.totalOrders }}</p>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Total Products</p>
                    <p class="text-3xl font-bold text-blue-600">{{ stats.totalProducts }}</p>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Total Users</p>
                    <p class="text-3xl font-bold text-blue-600">{{ stats.totalUsers }}</p>
                </div>
            </div>

            <div v-if="stats.lowStockProducts?.length" class="mt-8">
                <h2 class="text-2xl font-heading font-bold mb-4">Low Stock Products</h2>
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow overflow-hidden">
                    <table class="min-w-full">
                        <thead class="bg-slate-50 dark:bg-slate-700">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                    Product</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                    Stock</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            <tr v-for="product in stats.lowStockProducts" :key="product.id">
                                <td class="px-6 py-4">{{ product.name }}</td>
                                <td class="px-6 py-4 text-red-600">{{ product.stock_quantity }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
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
const stats = ref<any>({});
const loading = ref(false);

onMounted(async () => {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data;
    } finally {
        loading.value = false;
    }
});
</script>
