import { defineStore } from 'pinia';
import cartService from '../services/cartService';
import { useToastStore } from './toastStore';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        itemsCount: 0,
        subtotal: 0,
        formattedSubtotal: '₹0.00',
        shippingFee: 0,
        formattedShippingFee: 'Free',
        total: 0,
        formattedTotal: '₹0.00',
        freeShippingMin: 499,
        freeShippingRemaining: 499,
        isDrawerOpen: false,
        loading: false,
    }),
    actions: {
        async fetchCart() {
            try {
                const res = await cartService.getCart();
                if (res.success && res.data) {
                    this.updateCartData(res.data);
                }
            } catch (err) {
                console.error('Failed to load cart:', err);
            }
        },
        async addToCart(productId, variantId = null, quantity = 1) {
            this.loading = true;
            const toast = useToastStore();
            try {
                const res = await cartService.addItem(productId, variantId, quantity);
                if (res.success && res.data) {
                    this.updateCartData(res.data);
                    toast.success('Added to your beauty bag!');
                    this.isDrawerOpen = true; // Open drawer for immediate feedback
                    return true;
                }
            } catch (err) {
                toast.error(err.response?.data?.message || 'Failed to add item to bag.');
                return false;
            } finally {
                this.loading = false;
            }
        },
        async updateQuantity(itemId, quantity) {
            if (quantity <= 0) {
                return this.removeItem(itemId);
            }
            try {
                const res = await cartService.updateItem(itemId, quantity);
                if (res.success && res.data) {
                    this.updateCartData(res.data);
                }
            } catch (err) {
                console.error('Failed to update item quantity:', err);
            }
        },
        async removeItem(itemId) {
            const toast = useToastStore();
            try {
                const res = await cartService.removeItem(itemId);
                if (res.success && res.data) {
                    this.updateCartData(res.data);
                    toast.info('Item removed from bag.');
                }
            } catch (err) {
                toast.error('Failed to remove item.');
            }
        },
        async clearCart() {
            try {
                const res = await cartService.clearCart();
                if (res.success && res.data) {
                    this.updateCartData(res.data);
                }
            } catch (err) {
                console.error('Failed to clear cart:', err);
            }
        },
        updateCartData(data) {
            this.items = data.items || [];
            this.itemsCount = data.items_count || 0;
            this.subtotal = data.subtotal || 0;
            this.formattedSubtotal = data.formatted_subtotal || '₹0.00';
            this.shippingFee = data.shipping_fee || 0;
            this.formattedShippingFee = data.formatted_shipping_fee || 'Free';
            this.total = data.total || 0;
            this.formattedTotal = data.formatted_total || '₹0.00';
            this.freeShippingMin = data.free_shipping_min || 499;
            this.freeShippingRemaining = data.free_shipping_remaining || 0;
        },
        openDrawer() {
            this.isDrawerOpen = true;
        },
        closeDrawer() {
            this.isDrawerOpen = false;
        },
        toggleDrawer() {
            this.isDrawerOpen = !this.isDrawerOpen;
        },
    },
});
