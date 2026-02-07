<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold mb-8">{{ t('Products') }}</h1>

            <div v-if="productStore.loading" class="text-center py-12">Loading...</div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="product in productStore.products" :key="product.id"
                    class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <h3 class="text-xl font-heading font-semibold mb-2">{{ product.name }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-4">{{ product.description }}</p>
                    <p class="text-2xl font-bold text-blue-600 mb-4">${{ product.price.toFixed(2) }}</p>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                        Stock: {{ product.stockQuantity }}
                    </p>

                    <button v-if="authStore.isAuthenticated" @click="addToCart(product.id)"
                        :disabled="product.stockQuantity === 0"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        :id="`add-to-cart-${product.id}`">
                        {{ product.stockQuantity === 0 ? t('Out of Stock') : t('Add to Cart') }}
                    </button>

                    <router-link v-else to="/login"
                        class="block w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-center">
                        {{ t('Login') }}
                    </router-link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';
import { useProductStore } from '@/stores/products';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';

const { t } = useI18n();
const productStore = useProductStore();
const cartStore = useCartStore();
const authStore = useAuthStore();

onMounted(() => {
    productStore.fetchProducts();
});

const addToCart = async (productId: number) => {
    try {
        await cartStore.addToCart(productId, 1);
        alert('Added to cart!');
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to add to cart');
    }
};
</script>
