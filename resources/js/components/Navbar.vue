<template>
  <nav class="bg-white dark:bg-slate-800 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center space-x-8">
          <router-link to="/" class="text-xl font-heading font-bold text-blue-600 dark:text-blue-400">
            Store
          </router-link>
          <router-link to="/products" class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400">
            {{ t('Products') }}
          </router-link>
        </div>

        <div class="flex items-center space-x-4">
          <template v-if="authStore.isAuthenticated">
            <router-link 
              to="/cart" 
              class="relative p-2 text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400"
              id="cart-link"
            >
              <ShoppingCartIcon class="h-6 w-6" />
              <span 
                v-if="cartStore.cart?.items.length" 
                class="absolute -top-1 -right-1 bg-blue-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center"
              >
                {{ cartStore.cart.items.length }}
              </span>
            </router-link>

            <router-link to="/orders" class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400">
              {{ t('Orders') }}
            </router-link>

            <router-link 
              v-if="authStore.isAdmin" 
              to="/admin" 
              class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400"
            >
              {{ t('Admin') }}
            </router-link>

            <span class="text-sm text-slate-600 dark:text-slate-400">
              {{ t('Your balance') }}: ${{ authStore.user?.balance.toFixed(2) }}
            </span>

            <button 
              @click="handleLogout" 
              class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded hover:bg-slate-300 dark:hover:bg-slate-600"
              id="logout-button"
            >
              {{ t('Logout') }}
            </button>
          </template>

          <template v-else>
            <router-link 
              to="/login" 
              class="px-4 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300 rounded hover:bg-slate-300 dark:hover:bg-slate-600"
              id="login-link"
            >
              {{ t('Login') }}
            </router-link>
            <router-link 
              to="/register" 
              class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
              id="register-link"
            >
              {{ t('Register') }}
            </router-link>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useI18n } from 'vue-i18n';
import { ShoppingCartIcon } from '@heroicons/vue/24/outline';
import { useAuthStore } from '@/stores/auth';
import { useCartStore } from '@/stores/cart';

const { t } = useI18n();
const router = useRouter();
const authStore = useAuthStore();
const cartStore = useCartStore();

onMounted(() => {
  if (authStore.isAuthenticated) {
    cartStore.fetchCart();
  }
});

const handleLogout = async () => {
  authStore.logout();
  router.push('/login');
};
</script>
