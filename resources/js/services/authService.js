import api from './api';

export default {
    register(payload) {
        return api.post('/register', payload);
    },
    login(payload) {
        return api.post('/login', payload);
    },
    logout() {
        return api.post('/logout');
    },
    getUser() {
        return api.get('/user');
    },
    updateProfile(payload) {
        return api.put('/user', payload);
    },
    forgotPassword(payload) {
        return api.post('/forgot-password', payload);
    },
    resetPassword(payload) {
        return api.post('/reset-password', payload);
    },
};
