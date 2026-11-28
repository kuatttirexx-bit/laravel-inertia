// Muat gaya global aplikasi.
import '../css/app.css';
// Muat stylesheet Bootstrap.
import 'bootstrap/dist/css/bootstrap.min.css';
// Aktifkan perilaku komponen Bootstrap.
import 'bootstrap';
// Siapkan klien HTTP untuk permintaan AJAX.
import './bootstrap';

// Gunakan API Inertia untuk createInertiaApp.
import { createInertiaApp } from '@inertiajs/vue3';
// Cari komponen halaman Inertia.
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
// Gunakan API Vue untuk createApp, h.
import { createApp, h } from 'vue';
// Sediakan helper rute Laravel di Vue.
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// Tentukan nama aplikasi pada judul halaman.
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// Konfigurasikan aplikasi Inertia dan Vue.
createInertiaApp({
    // Siapkan judul halaman berdasarkan nama aplikasi.
    title: (title) => `${title} - ${appName}`,
    // Tentukan pemetaan komponen halaman.
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            // Temukan seluruh berkas halaman Vue.
            import.meta.glob('./Pages/**/*.vue'),
        ),
    // Pasang aplikasi Inertia pada elemen halaman.
    setup({ el, App, props, plugin }) {
        // Pasang plugin lalu tampilkan aplikasi Vue.
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            // Pasang aplikasi ke elemen halaman.
            .mount(el);
    },
    // Tentukan indikator proses navigasi.
    progress: {
        // Tentukan warna indikator navigasi.
        color: '#4B5563',
    },
});
