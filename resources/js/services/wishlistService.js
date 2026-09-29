import api from './api';

export default {
    getWishlist() {
        return api.get('/wishlist');
    },
    toggle(productId) {
        return api.post('/wishlist', { product_id: productId });
    },
    remove(productId) {
        return api.delete(`/wishlist/${productId}`);
    },
};
