<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-3xl font-heading font-bold mb-8">{{ t('Cart') }}</h1>

            <div v-if="cartStore.loading" class="text-center py-12">Loading...</div>

            <div v-else-if="!cartStore.cart || cartStore.cart.items.length === 0" class="text-center py-12">
                <p class="text-slate-600 dark:text-slate-400 mb-4">Your cart is empty</p>
                <router-link to="/products" class="text-blue-600 hover:underline">
                    Browse products
                </router-link>
            </div>

            <div v-else>
                <div class="space-y-4 mb-8">
                    <div v-for="item in cartStore.cart.items" :key="item.id"
                        class="bg-white dark:bg-slate-800 rounded-lg shadow p-6 flex justify-between items-center">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold">{{ item.product.name }}</h3>
                            <p class="text-slate-600 dark:text-slate-400">${{ item.product.price.toFixed(2) }}</p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <input type="number" :value="item.quantity" @change="updateQuantity(item.id, $event)"
                                min="1" :max="item.product.stockQuantity"
                                class="w-20 px-2 py-1 border border-slate-300 dark:border-slate-600 rounded bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                                :id="`quantity-${item.id}`" />
                            <p class="font-semibold w-24 text-right">${{ item.subtotal.toFixed(2) }}</p>
                            <button @click="removeItem(item.id)"
                                class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded"
                                :id="`remove-${item.id}`" :aria-label="t('Remove item')">
                                <TrashIcon class="h-5 w-5" />
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-xl font-semibold">{{ t('Total') }}:</span>
                        <span class="text-2xl font-bold text-blue-600">${{ cartStore.cart.total.toFixed(2) }}</span>
                    </div>

                    <button @click="handleCheckout" :disabled="loading"
                        class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
                        id="checkout-button">
                        {{ loading ? 'Processing...' : t('Pay') }}
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import { TrashIcon } from '@heroicons/vue/24/outline';
import AppLayout from '@/layouts/AppLayout.vue';
import { useCartStore } from '@/stores/cart';
import { useAuthStore } from '@/stores/auth';

const { t } = useI18n();
const router = useRouter();
const cartStore = useCartStore();
const authStore = useAuthStore();
const loading = ref(false);

onMounted(() => {
    cartStore.fetchCart();
});

const updateQuantity = async (itemId: number, event: Event) => {
    const target = event.target as HTMLInputElement;
    const quantity = parseInt(target.value);

    try {
        await cartStore.updateQuantity(itemId, quantity);
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to update quantity');
    }
};

const removeItem = async (itemId: number) => {
    try {
        await cartStore.removeFromCart(itemId);
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to remove item');
    }
};

const handleCheckout = async () => {
    loading.value = true;

    try {
        await cartStore.checkout();
        await authStore.fetchUser();
        alert('Order placed successfully!');
        router.push('/orders');
    } catch (error: any) {
        alert(error.response?.data?.message || 'Checkout failed');
    } finally {
        loading.value = false;
    }
};
</script>
