import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';
import Items from './components/Items.vue';
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

if(token){
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
}

const app = createApp({});
app.component('items-component', Items);
app.mount('#app');

window.axios = axios;

