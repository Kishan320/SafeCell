import api from './api';

export default {
    getAddresses() {
        return api.get('/addresses');
    },
    createAddress(payload) {
        return api.post('/addresses', payload);
    },
    updateAddress(id, payload) {
        return api.put(`/addresses/${id}`, payload);
    },
    deleteAddress(id) {
        return api.delete(`/addresses/${id}`);
    },
    setDefaultAddress(id) {
        return api.post(`/addresses/${id}/set-default`);
    },
};
