// =====================================
// bootstrap.js
// Sets up Axios for HTTP requests and configures default headers
// =====================================
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
