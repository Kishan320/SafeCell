import api from './api';

export default {
    getProducts(params = {}) {
        return api.get('/products', { params });
    },
    getProductBySlug(slug) {
        return api.get(`/products/${slug}`);
    },
    getFeaturedProducts() {
        return api.get('/featured-products');
    },
    getBestSellers() {
        return api.get('/best-sellers');
    },
    getNewArrivals() {
        return api.get('/new-arrivals');
    },
    getProductReviews(productId, page = 1) {
        return api.get(`/products/${productId}/reviews`, { params: { page } });
    },
    submitProductReview(productId, payload) {
        return api.post(`/products/${productId}/reviews`, payload);
    },
};
