<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h1 class="text-4xl font-heading font-bold text-center mb-8">
                {{ t('Welcome to Our Store') }}
            </h1>
            <div class="text-center">
                <router-link to="/products"
                    class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                    id="browse-products-button">
                    {{ t('Products') }}
                </router-link>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import AppLayout from '@/layouts/AppLayout.vue';

const { t } = useI18n();
</script>
