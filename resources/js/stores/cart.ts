import { defineStore } from 'pinia';
import api from '@/services/api';
import type { Cart } from '@/types';

export const useCartStore = defineStore('cart', {
  state: () => ({
    cart: null as Cart | null,
    loading: false,
  }),
  actions: {
    async fetchCart() {
      this.loading = true;
      try {
        const { data } = await api.get('/cart');
        this.cart = data.data;
      } finally {
        this.loading = false;
      }
    },
    async addToCart(productId: number, quantity: number = 1) {
      await api.post('/cart', { productId, quantity });
      await this.fetchCart();
    },
    async updateQuantity(itemId: number, quantity: number) {
      await api.put(`/cart/${itemId}`, { quantity });
      await this.fetchCart();
    },
    async removeFromCart(itemId: number) {
      await api.delete(`/cart/${itemId}`);
      await this.fetchCart();
    },
    async checkout() {
      const { data } = await api.post('/checkout');
      this.cart = null;
      return data;
    },
  },
});
