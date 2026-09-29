import api from './api';

export default {
    getBanners() {
        return api.get('/banners');
    },
    getSettings() {
        return api.get('/site-settings');
    },
    sendContactMessage(payload) {
        return api.post('/contact', payload);
    },
    subscribeNewsletter(email) {
        return api.post('/newsletter/subscribe', { email });
    },
};
