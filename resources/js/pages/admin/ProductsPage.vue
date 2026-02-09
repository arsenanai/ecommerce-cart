<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-heading font-bold">Manage Products</h1>
                <button @click="showCreateForm = true"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700" id="create-product-button">
                    {{ t('Create Product') }}
                </button>
            </div>

            <div v-if="loading" class="text-center py-12">Loading...</div>

            <div v-else class="bg-white dark:bg-slate-800 rounded-lg shadow overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-slate-50 dark:bg-slate-700">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                Name</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                Price</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                Stock</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                Status</th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-300 uppercase">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        <tr v-for="product in products" :key="product.id">
                            <td class="px-6 py-4">{{ product.name }}</td>
                            <td class="px-6 py-4">${{ product.price.toFixed(2) }}</td>
                            <td class="px-6 py-4">{{ product.stockQuantity }}</td>
                            <td class="px-6 py-4">
                                <span :class="product.isActive ? 'text-green-600' : 'text-red-600'">
                                    {{ product.isActive ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                <button @click="editProduct(product)" class="text-blue-600 hover:underline"
                                    :id="`edit-product-${product.id}`" :aria-label="t('Edit product')">
                                    Edit
                                </button>
                                <button @click="deleteProduct(product.id)" class="text-red-600 hover:underline"
                                    :id="`delete-product-${product.id}`" :aria-label="t('Delete product')">
                                    {{ t('Delete') }}
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="showCreateForm || editingProduct"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
                <div class="bg-white dark:bg-slate-800 rounded-lg p-6 max-w-md w-full">
                    <h2 class="text-2xl font-bold mb-4">{{ editingProduct ? t('Update Product') : t('Create Product') }}
                    </h2>

                    <form @submit.prevent="saveProduct" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ t('Product Name') }}</label>
                            <input v-model="form.name" type="text" required
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                                id="product-name-input" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">{{ t('Description') }}</label>
                            <textarea v-model="form.description"
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                                id="product-description-input" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">{{ t('Price') }}</label>
                            <input v-model.number="form.price" type="number" step="0.01" required
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                                id="product-price-input" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">{{ t('Stock Quantity') }}</label>
                            <input v-model.number="form.stockQuantity" type="number" required
                                class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100"
                                id="product-stock-input" />
                        </div>

                        <div class="flex items-center">
                            <input v-model="form.isActive" type="checkbox" class="mr-2" id="product-active-input" />
                            <label>{{ t('Active') }}</label>
                        </div>

                        <div class="flex space-x-2">
                            <button type="submit"
                                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                id="save-product-button">
                                {{ t('Save') }}
                            </button>
                            <button type="button" @click="cancelEdit"
                                class="flex-1 px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600"
                                id="cancel-product-button">
                                Cancel
                            </button>
                        </div>
                    </form>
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
import type { Product } from '@/types';

const { t } = useI18n();
const products = ref<Product[]>([]);
const loading = ref(false);
const showCreateForm = ref(false);
const editingProduct = ref<Product | null>(null);
const form = ref({
    name: '',
    description: '',
    price: 0,
    stockQuantity: 0,
    isActive: true,
});

onMounted(() => fetchProducts());

const fetchProducts = async () => {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/products');
        products.value = data.data;
    } finally {
        loading.value = false;
    }
};

const editProduct = (product: Product) => {
    editingProduct.value = product;
    form.value = {
        name: product.name,
        description: product.description || '',
        price: product.price,
        stockQuantity: product.stockQuantity,
        isActive: product.isActive,
    };
};

const saveProduct = async () => {
    try {
        if (editingProduct.value) {
            await api.put(`/admin/products/${editingProduct.value.id}`, form.value);
        } else {
            await api.post('/admin/products', form.value);
        }
        await fetchProducts();
        cancelEdit();
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to save product');
    }
};

const deleteProduct = async (id: number) => {
    if (!confirm('Are you sure?')) return;

    try {
        await api.delete(`/admin/products/${id}`);
        await fetchProducts();
    } catch (error: any) {
        alert(error.response?.data?.message || 'Failed to delete product');
    }
};

const cancelEdit = () => {
    showCreateForm.value = false;
    editingProduct.value = null;
    form.value = {
        name: '',
        description: '',
        price: 0,
        stockQuantity: 0,
        isActive: true,
    };
};
</script>
