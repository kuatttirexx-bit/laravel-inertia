// Gunakan axios untuk kebutuhan aplikasi.
import axios from 'axios';
// Jadikan axios tersedia secara global.
window.axios = axios;

// Tandai permintaan sebagai AJAX.
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
