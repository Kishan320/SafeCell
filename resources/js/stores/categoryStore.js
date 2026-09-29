import { defineStore } from 'pinia';
import categoryService from '../services/categoryService';

export const useCategoryStore = defineStore('category', {
    state: () => ({
        categories: [],
        brands: [],
        loading: false,
    }),
    actions: {
        async fetchCategoriesAndBrands() {
            this.loading = true;
            try {
                const [catRes, brandRes] = await Promise.all([
                    categoryService.getCategories(),
                    categoryService.getBrands(),
                ]);
                if (catRes.success) this.categories = catRes.data || [];
                if (brandRes.success) this.brands = brandRes.data || [];
            } catch (err) {
                console.error('Failed to load categories/brands:', err);
            } finally {
                this.loading = false;
            }
        },
    },
});
