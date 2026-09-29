import { defineStore } from 'pinia';
import productService from '../services/productService';

export const useProductStore = defineStore('product', {
    state: () => ({
        products: [],
        pagination: {
            currentPage: 1,
            lastPage: 1,
            total: 0,
            perPage: 12,
        },
        featuredProducts: [],
        bestSellers: [],
        newArrivals: [],
        currentProduct: null,
        relatedProducts: [],
        loading: false,
        detailLoading: false,
        error: null,
        // Active filters
        filters: {
            search: '',
            category: '',
            brand: '',
            skin_type: '',
            routine_step: '',
            min_price: '',
            max_price: '',
            sort: 'newest',
            page: 1,
        },
    }),
    actions: {
        async fetchProducts(customFilters = {}) {
            this.loading = true;
            this.error = null;
            try {
                const params = { ...this.filters, ...customFilters };
                const res = await productService.getProducts(params);
                if (res.success && res.data) {
                    this.products = res.data.data || [];
                    this.pagination = {
                        currentPage: res.data.current_page,
                        lastPage: res.data.last_page,
                        total: res.data.total,
                        perPage: res.data.per_page,
                    };
                }
            } catch (err) {
                this.error = err.response?.data?.message || 'Failed to load products.';
            } finally {
                this.loading = false;
            }
        },
        async fetchHomeSections() {
            try {
                const [featRes, bestRes, newRes] = await Promise.all([
                    productService.getFeaturedProducts(),
                    productService.getBestSellers(),
                    productService.getNewArrivals(),
                ]);
                if (featRes.success) this.featuredProducts = featRes.data || [];
                if (bestRes.success) this.bestSellers = bestRes.data || [];
                if (newRes.success) this.newArrivals = newRes.data || [];
            } catch (err) {
                console.error('Error loading home sections:', err);
            }
        },
        async fetchProductDetails(slug) {
            this.detailLoading = true;
            this.currentProduct = null;
            this.relatedProducts = [];
            try {
                const res = await productService.getProductBySlug(slug);
                if (res.success && res.data) {
                    this.currentProduct = res.data.product;
                    this.relatedProducts = res.data.related || [];
                }
            } catch (err) {
                this.error = err.response?.data?.message || 'Product not found.';
            } finally {
                this.detailLoading = false;
            }
        },
        setFilter(key, value) {
            this.filters[key] = value;
            this.filters.page = 1;
        },
        resetFilters() {
            this.filters = {
                search: '',
                category: '',
                brand: '',
                skin_type: '',
                routine_step: '',
                min_price: '',
                max_price: '',
                sort: 'newest',
                page: 1,
            };
        },
    },
});
