import { defineStore } from 'pinia';
import api from '@/services/api';
import type { Product } from '@/types';

export const useProductStore = defineStore('products', {
  state: () => ({
    products: [] as Product[],
    loading: false,
  }),
  actions: {
    async fetchProducts() {
      this.loading = true;
      try {
        const { data } = await api.get('/products');
        this.products = data.data;
      } finally {
        this.loading = false;
      }
    },
    async fetchProduct(id: number) {
      const { data } = await api.get(`/products/${id}`);
      return data.data as Product;
    },
  },
});
