<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold mb-8">{{ t('Orders') }}</h1>

            <div v-if="loading" class="text-center py-12">Loading...</div>

            <div v-else-if="orders.length === 0" class="text-center py-12">
                <p class="text-slate-600 dark:text-slate-400">No orders yet</p>
            </div>

            <div v-else class="space-y-4">
                <div v-for="order in orders" :key="order.id" class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Order #{{ order.id }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400">{{ formatDate(order.createdAt) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-2xl font-bold text-blue-600">${{ order.totalAmount.toFixed(2) }}</p>
                            <span
                                class="inline-block px-2 py-1 text-xs rounded bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                {{ order.status }}
                            </span>
                        </div>
                    </div>

                    <div v-if="order.items" class="space-y-2">
                        <div v-for="item in order.items" :key="item.id" class="flex justify-between text-sm">
                            <span>{{ item.productName }} x{{ item.quantity }}</span>
                            <span>${{ item.subtotal.toFixed(2) }}</span>
                        </div>
                    </div>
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
import type { Order } from '@/types';

const { t } = useI18n();
const orders = ref<Order[]>([]);
const loading = ref(false);

onMounted(async () => {
    loading.value = true;
    try {
        const { data } = await api.get('/orders');
        orders.value = data.data;
    } finally {
        loading.value = false;
    }
});

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString();
};
</script>
