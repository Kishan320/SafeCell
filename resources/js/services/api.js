import axios from 'axios';

// Ensure guest session ID exists
let sessionId = localStorage.getItem('safecell_session_id');
if (!sessionId) {
    sessionId = 'sess_' + Math.random().toString(36).substring(2) + Date.now().toString(36);
    localStorage.setItem('safecell_session_id', sessionId);
}

// Compute API base URL adaptively for both virtualhost/artisan serve and XAMPP subfolder setups
const getApiBaseUrl = () => {
    if (import.meta.env.VITE_API_BASE_URL) {
        return import.meta.env.VITE_API_BASE_URL;
    }
    if (typeof window !== 'undefined' && window.location.pathname.includes('/public')) {
        const publicIdx = window.location.pathname.indexOf('/public');
        return window.location.pathname.substring(0, publicIdx + 7) + '/api/v1';
    }
    return '/api/v1';
};

const api = axios.create({
    baseURL: getApiBaseUrl(),
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Session-Id': sessionId,
    },
});

// Request interceptor: attach bearer token if logged in
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('safecell_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
}, (error) => {
    return Promise.reject(error);
});

// Response interceptor: handle token expiration or server error responses
api.interceptors.response.use(
    (response) => response.data,
    (error) => {
        if (error.response) {
            const { status } = error.response;
            if (status === 401) {
                // If token invalid, remove it
                localStorage.removeItem('safecell_token');
                localStorage.removeItem('safecell_user');
            }
        }
        return Promise.reject(error);
    }
);

export default api;
