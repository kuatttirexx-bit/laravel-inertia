// Gunakan tema bawaan Tailwind.
import defaultTheme from 'tailwindcss/defaultTheme';
// Tambahkan gaya formulir Tailwind.
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
// Ekspor konfigurasi untuk alat build.
export default {
    // Tentukan lokasi berkas yang dipindai Tailwind.
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    // Tentukan pengaturan tema Tailwind.
    theme: {
        // Tentukan perluasan tema bawaan.
        extend: {
            // Tentukan keluarga font antarmuka.
            fontFamily: {
                // Tentukan font sans-serif utama.
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    // Tentukan plugin yang digunakan Vite.
    plugins: [forms],
};
