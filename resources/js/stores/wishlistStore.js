import { defineStore } from 'pinia';
import wishlistService from '../services/wishlistService';
import { useAuthStore } from './authStore';
import { useToastStore } from './toastStore';

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        items: [],
        count: 0,
        loading: false,
    }),
    getters: {
        itemIds: (state) => state.items.map(p => p.id),
        isInWishlist: (state) => (productId) => state.items.some(p => p.id === productId),
    },
    actions: {
        async fetchWishlist() {
            const auth = useAuthStore();
            if (!auth.isAuthenticated) {
                this.items = [];
                this.count = 0;
                return;
            }
            try {
                const res = await wishlistService.getWishlist();
                if (res.success && res.data) {
                    this.items = res.data.items || [];
                    this.count = res.data.count || 0;
                }
            } catch (err) {
                console.error('Failed to load wishlist:', err);
            }
        },
        async toggleWishlist(product) {
            const auth = useAuthStore();
            const toast = useToastStore();

            if (!auth.isAuthenticated) {
                toast.info('Please log in to save items to your wishlist.');
                return false;
            }

            try {
                const res = await wishlistService.toggle(product.id);
                if (res.success && res.data) {
                    if (res.data.in_wishlist) {
                        this.items.push(product);
                        toast.success('Added to wishlist');
                    } else {
                        this.items = this.items.filter(p => p.id !== product.id);
                        toast.info('Removed from wishlist');
                    }
                    this.count = res.data.count;
                    return res.data.in_wishlist;
                }
            } catch (err) {
                toast.error('Could not update wishlist.');
                return false;
            }
        },
        async remove(productId) {
            const toast = useToastStore();
            try {
                const res = await wishlistService.remove(productId);
                if (res.success && res.data) {
                    this.items = res.data.items || [];
                    this.count = res.data.count || 0;
                    toast.info('Item removed from wishlist');
                }
            } catch (err) {
                toast.error('Failed to remove item.');
            }
        },
    },
});
