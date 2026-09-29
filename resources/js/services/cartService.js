import api from './api';

export default {
    getCart() {
        return api.get('/cart');
    },
    addItem(productId, variantId = null, quantity = 1) {
        return api.post('/cart/items', {
            product_id: productId,
            variant_id: variantId,
            quantity,
        });
    },
    updateItem(itemId, quantity) {
        return api.put(`/cart/items/${itemId}`, { quantity });
    },
    removeItem(itemId) {
        return api.delete(`/cart/items/${itemId}`);
    },
    clearCart() {
        return api.delete('/cart');
    },
};
