// Gunakan API konfigurasi Vite.
import { defineConfig } from 'vite';
// Gunakan API konfigurasi Vite.
import laravel from 'laravel-vite-plugin';
// Gunakan API konfigurasi Vite.
import vue from '@vitejs/plugin-vue';

// Ekspor konfigurasi untuk alat build.
export default defineConfig({
    // Tentukan plugin yang digunakan Vite.
    plugins: [
        laravel({
            // Tentukan berkas masuk untuk proses build.
            input: 'resources/js/app.js',
            // Tentukan pembaruan otomatis saat berkas berubah.
            refresh: true,
        // Jalankan perintah aplikasi.
        }),
        vue({
            // Tentukan opsi kompilasi template Vue.
            template: {
                // Tentukan penyesuaian URL aset template.
                transformAssetUrls: {
                    // Tentukan direktori dasar aset.
                    base: null,
                    // Tentukan pemrosesan URL absolut.
                    includeAbsolute: false,
                },
            },
        // Jalankan perintah aplikasi.
        }),
    ],
});
