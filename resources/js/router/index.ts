import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      component: () => import('@/pages/HomePage.vue'),
      name: 'home',
    },
    {
      path: '/login',
      component: () => import('@/pages/LoginPage.vue'),
      name: 'login',
    },
    {
      path: '/register',
      component: () => import('@/pages/RegisterPage.vue'),
      name: 'register',
    },
    {
      path: '/products',
      component: () => import('@/pages/ProductsPage.vue'),
      name: 'products',
    },
    {
      path: '/cart',
      component: () => import('@/pages/CartPage.vue'),
      name: 'cart',
      meta: { requiresAuth: true },
    },
    {
      path: '/orders',
      component: () => import('@/pages/OrdersPage.vue'),
      name: 'orders',
      meta: { requiresAuth: true },
    },
    {
      path: '/admin',
      component: () => import('@/pages/admin/DashboardPage.vue'),
      name: 'admin',
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin/products',
      component: () => import('@/pages/admin/ProductsPage.vue'),
      name: 'admin-products',
      meta: { requiresAuth: true, requiresAdmin: true },
    },
    {
      path: '/admin/settings',
      component: () => import('@/pages/admin/SettingsPage.vue'),
      name: 'admin-settings',
      meta: { requiresAuth: true, requiresAdmin: true },
    },
  ],
});

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();

  if (authStore.isAuthenticated && !authStore.user) {
    await authStore.fetchUser();
  }

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' });
  } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next({ name: 'home' });
  } else {
    next();
  }
});

export default router;
