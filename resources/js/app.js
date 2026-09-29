import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import { useAuthStore } from './stores/authStore';
import { useCartStore } from './stores/cartStore';
import { useWishlistStore } from './stores/wishlistStore';

const app = createApp(App);
const pinia = createPinia();

app.use(pinia);
app.use(router);

// Initialize user session and cart
const authStore = useAuthStore();
const cartStore = useCartStore();
const wishlistStore = useWishlistStore();

// Bootstrap stores asynchronously
if (authStore.token) {
    authStore.fetchUser().catch(() => {});
    wishlistStore.fetchWishlist().catch(() => {});
}
cartStore.fetchCart().catch(() => {});

app.mount('#app');
