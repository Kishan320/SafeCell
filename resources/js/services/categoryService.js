import api from './api';

export default {
    getCategories() {
        return api.get('/categories');
    },
    getCategoryProducts(slug, params = {}) {
        return api.get(`/categories/${slug}/products`, { params });
    },
    getBrands() {
        return api.get('/brands');
    },
};
