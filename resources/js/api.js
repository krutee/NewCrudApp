import axios from 'axios';

const api = axios.create({
    baseURL: '/records', // or '/api' if using api.php
    headers: {
        'Content-Type': 'application/json',
    },
});

export default api;
