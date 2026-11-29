import api from './api';

export default {
    getOrders(page = 1) {
        return api.get('/orders', { params: { page } });
    },
    getOrder(id) {
        return api.get(`/orders/${id}`);
    },
    getOrderByNumber(orderNumber) {
        return api.get(`/orders/number/${orderNumber}`);
    },
    createOrder(payload) {
        return api.post('/orders', payload);
    },
    cancelOrder(id, reason = '') {
        return api.post(`/orders/${id}/cancel`, { reason });
    },
    validateCoupon(code, subtotal) {
        return api.post('/coupons/validate', { code, subtotal });
    },
};
