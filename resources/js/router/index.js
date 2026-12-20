import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';

// Layouts
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

// Storefront Pages
import Home from '@/pages/Home.vue';
import Shop from '@/pages/Shop.vue';
import ProductDetails from '@/pages/ProductDetails.vue';
import Cart from '@/pages/Cart.vue';
import Checkout from '@/pages/Checkout.vue';
import OrderSuccess from '@/pages/OrderSuccess.vue';
import Wishlist from '@/pages/Wishlist.vue';
import About from '@/pages/About.vue';
import Contact from '@/pages/Contact.vue';
import NotFound from '@/pages/NotFound.vue';

// Auth Pages
import Login from '@/pages/Login.vue';
import Register from '@/pages/Register.vue';
import ForgotPassword from '@/pages/ForgotPassword.vue';

// Account Pages
import AccountLayout from '@/pages/Account/Layout.vue';
import AccountOrders from '@/pages/Account/Orders.vue';
import AccountAddresses from '@/pages/Account/Addresses.vue';
import AccountProfile from '@/pages/Account/Profile.vue';

// Policy Pages
import ShippingPolicy from '@/pages/Policies/ShippingPolicy.vue';
import RefundPolicy from '@/pages/Policies/RefundPolicy.vue';
import PrivacyPolicy from '@/pages/Policies/PrivacyPolicy.vue';
import TermsConditions from '@/pages/Policies/TermsConditions.vue';

// Admin Pages
import AdminDashboard from '@/pages/Admin/Dashboard.vue';
import AdminProducts from '@/pages/Admin/Products.vue';
import AdminCategories from '@/pages/Admin/Categories.vue';
import AdminBrands from '@/pages/Admin/Brands.vue';
import AdminOrders from '@/pages/Admin/Orders.vue';
import AdminCustomers from '@/pages/Admin/Customers.vue';
import AdminInventory from '@/pages/Admin/Inventory.vue';
import AdminCoupons from '@/pages/Admin/Coupons.vue';
import AdminBanners from '@/pages/Admin/Banners.vue';
import AdminReviews from '@/pages/Admin/Reviews.vue';
import AdminSettings from '@/pages/Admin/Settings.vue';

const routes = [
    // Storefront with DefaultLayout
    {
        path: '/',
        component: DefaultLayout,
        children: [
            { path: '', name: 'home', component: Home },
            { path: 'shop', name: 'shop', component: Shop },
            { path: 'product/:slug', name: 'product-details', component: ProductDetails },
            { path: 'cart', name: 'cart', component: Cart },
            { path: 'checkout', name: 'checkout', component: Checkout },
            { path: 'order-success/:orderNumber', name: 'order-success', component: OrderSuccess },
            { path: 'wishlist', name: 'wishlist', component: Wishlist },
            { path: 'about', name: 'about', component: About },
            { path: 'contact', name: 'contact', component: Contact },

            // Auth (Guest Only)
            { path: 'login', name: 'login', component: Login, meta: { guestOnly: true } },
            { path: 'register', name: 'register', component: Register, meta: { guestOnly: true } },
            { path: 'forgot-password', name: 'forgot-password', component: ForgotPassword, meta: { guestOnly: true } },

            // Customer Portal
            {
                path: 'account',
                component: AccountLayout,
                meta: { requiresAuth: true },
                children: [
                    { path: '', redirect: { name: 'account-orders' } },
                    { path: 'orders', name: 'account-orders', component: AccountOrders },
                    { path: 'addresses', name: 'account-addresses', component: AccountAddresses },
                    { path: 'profile', name: 'account-profile', component: AccountProfile },
                ],
            },

            // Legal & Information Policies
            { path: 'shipping-policy', name: 'shipping-policy', component: ShippingPolicy },
            { path: 'refund-policy', name: 'refund-policy', component: RefundPolicy },
            { path: 'privacy-policy', name: 'privacy-policy', component: PrivacyPolicy },
            { path: 'terms-and-conditions', name: 'terms-and-conditions', component: TermsConditions },

            // 404 Fallback
            { path: ':pathMatch(.*)*', name: 'not-found', component: NotFound },
        ],
    },

    // Administrative Portal with AdminLayout
    {
        path: '/admin',
        component: AdminLayout,
        meta: { requiresAdmin: true },
        children: [
            { path: '', redirect: { name: 'admin-dashboard' } },
            { path: 'dashboard', name: 'admin-dashboard', component: AdminDashboard },
            { path: 'products', name: 'admin-products', component: AdminProducts },
            { path: 'categories', name: 'admin-categories', component: AdminCategories },
            { path: 'brands', name: 'admin-brands', component: AdminBrands },
            { path: 'orders', name: 'admin-orders', component: AdminOrders },
            { path: 'customers', name: 'admin-customers', component: AdminCustomers },
            { path: 'inventory', name: 'admin-inventory', component: AdminInventory },
            { path: 'coupons', name: 'admin-coupons', component: AdminCoupons },
            { path: 'banners', name: 'admin-banners', component: AdminBanners },
            { path: 'reviews', name: 'admin-reviews', component: AdminReviews },
            { path: 'settings', name: 'admin-settings', component: AdminSettings },
        ],
    },
];

const getBasePath = () => {
    if (typeof window !== 'undefined' && window.location.pathname.includes('/public')) {
        const publicIdx = window.location.pathname.indexOf('/public');
        return window.location.pathname.substring(0, publicIdx + 7);
    }
    return '/';
};

const router = createRouter({
    history: createWebHistory(getBasePath()),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }
        if (to.hash) {
            return {
                el: to.hash,
                behavior: 'smooth',
                top: 80,
            };
        }
        return { top: 0, behavior: 'smooth' };
    },
});

const seoByRoute = {
    home: {
        title: 'SafeCell Body Lotion | Dry & Combination Skin | 2% Niacinamide, Avocado Oil, 48H Hydration',
        description: 'Shop SafeCell Advanced Daily Moisturising Body Lotion (300 ml) — Pack of 1 (₹399), Pack of 2 (₹612) & Pack of 3 (₹799). With 2% Niacinamide, Avocado Oil, Pro-Vitamin B5, Glycerin & Vitamin E. Free delivery & 10% off with SAFECELL10.',
    },
    shop: {
        title: 'Shop SafeCell Body Lotion Packs (1, 2 & 3 Pack) | Save up to 57%',
        description: 'Compare Pack of 1 (₹399), Pack of 2 (₹612) and Pack of 3 (₹799) of SafeCell Body Lotion (300 ml) with 2% Niacinamide & Avocado Oil. Free delivery & extra 10% off with SAFECELL10.',
    },
    about: {
        title: 'About SafeCell | Rejuvenation • Protection • Purity',
        description: 'Learn about SafeCell Advanced Daily Moisturising Body Lotion and our dermatologist-tested 5-active formula crafted for all skin types.',
    },
    contact: {
        title: 'Contact SafeCell | Customer Care & Skincare Support',
        description: 'Need help choosing your pack or tracking your order? Reach out to the SafeCell support team.',
    },
};

router.afterEach((to) => {
    const meta = seoByRoute[to.name];
    if (meta) {
        document.title = meta.title;
        const descTag = document.querySelector('meta[name="description"]');
        if (descTag) {
            descTag.setAttribute('content', meta.description);
        }
    }
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    // Verify authentication from token if not yet loaded
    if (authStore.token && !authStore.user) {
        await authStore.fetchUser();
    }

    if (to.meta.requiresAdmin) {
        if (!authStore.isAuthenticated) {
            return next({ name: 'login', query: { redirect: to.fullPath } });
        }
        if (!authStore.isAdmin) {
            return next({ name: 'home' });
        }
    }

    if (to.meta.requiresAuth && !authStore.isAuthenticated) {
        return next({ name: 'login', query: { redirect: to.fullPath } });
    }

    if (to.meta.guestOnly && authStore.isAuthenticated) {
        return next({ name: 'home' });
    }

    next();
});

export default router;
