import api from './api';

export default {
    getDashboard() {
        return api.get('/admin/dashboard');
    },
    // Products
    getProducts(params = {}) {
        return api.get('/admin/products', { params });
    },
    getProduct(id) {
        return api.get(`/admin/products/${id}`);
    },
    createProduct(payload) {
        return api.post('/admin/products', payload);
    },
    updateProduct(id, payload) {
        return api.put(`/admin/products/${id}`, payload);
    },
    deleteProduct(id) {
        return api.delete(`/admin/products/${id}`);
    },
    uploadProductImage(formData) {
        return api.post('/admin/products/upload-image', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
    },
    uploadImage(formData, onUploadProgress) {
        return api.post('/admin/uploads', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
            onUploadProgress,
        });
    },
    // Categories
    getCategories() {
        return api.get('/admin/categories');
    },
    createCategory(payload) {
        return api.post('/admin/categories', payload);
    },
    updateCategory(id, payload) {
        return api.put(`/admin/categories/${id}`, payload);
    },
    deleteCategory(id) {
        return api.delete(`/admin/categories/${id}`);
    },
    // Brands
    getBrands() {
        return api.get('/admin/brands');
    },
    createBrand(payload) {
        return api.post('/admin/brands', payload);
    },
    updateBrand(id, payload) {
        return api.put(`/admin/brands/${id}`, payload);
    },
    deleteBrand(id) {
        return api.delete(`/admin/brands/${id}`);
    },
    // Orders
    getOrders(params = {}) {
        return api.get('/admin/orders', { params });
    },
    getOrder(id) {
        return api.get(`/admin/orders/${id}`);
    },
    updateOrderStatus(id, payload) {
        return api.put(`/admin/orders/${id}/status`, payload);
    },
    // Customers
    getCustomers(params = {}) {
        return api.get('/admin/customers', { params });
    },
    toggleCustomerStatus(id) {
        return api.put(`/admin/customers/${id}/toggle-status`);
    },
    // Inventory
    getInventory(params = {}) {
        return api.get('/admin/inventory', { params });
    },
    updateStock(id, payload) {
        return api.put(`/admin/inventory/${id}`, payload);
    },
    // Coupons
    getCoupons() {
        return api.get('/admin/coupons');
    },
    createCoupon(payload) {
        return api.post('/admin/coupons', payload);
    },
    updateCoupon(id, payload) {
        return api.put(`/admin/coupons/${id}`, payload);
    },
    deleteCoupon(id) {
        return api.delete(`/admin/coupons/${id}`);
    },
    // Banners
    getBanners() {
        return api.get('/admin/banners');
    },
    createBanner(payload) {
        return api.post('/admin/banners', payload);
    },
    updateBanner(id, payload) {
        return api.put(`/admin/banners/${id}`, payload);
    },
    deleteBanner(id) {
        return api.delete(`/admin/banners/${id}`);
    },
    // Reviews
    getReviews(params = {}) {
        return api.get('/admin/reviews', { params });
    },
    updateReviewStatus(id, status) {
        return api.put(`/admin/reviews/${id}/status`, { status });
    },
    deleteReview(id) {
        return api.delete(`/admin/reviews/${id}`);
    },
    // Settings
    getSettings() {
        return api.get('/admin/settings');
    },
    updateSettings(settings) {
        return api.put('/admin/settings', { settings });
    },
};
