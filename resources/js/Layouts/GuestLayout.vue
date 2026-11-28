<script setup>
// Gunakan komponen logo aplikasi.
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
// Gunakan API Inertia untuk Link.
import { Link } from '@inertiajs/vue3';
</script>

<!-- Tampilkan tata letak halaman tamu. -->
<template>
    <!-- Sejajarkan elemen pada wadah ini. -->
    <div
        class="flex min-h-screen flex-col items-center bg-gray-100 px-4 py-8 sm:justify-center sm:py-12"
    >
        <!-- Sejajarkan elemen pada wadah ini. -->
        <div class="mb-6 flex w-full max-w-md items-center justify-between">
            <!-- Sediakan tautan navigasi. -->
            <Link href="/" class="inline-flex items-center gap-3 text-gray-800 no-underline">
                <!-- Tampilkan identitas visual aplikasi. -->
                <ApplicationLogo class="h-10 w-10 fill-current text-indigo-600" />
                <!-- Tampilkan teks atau ikon pendamping. -->
                <span class="font-semibold">Laravel Inertia</span>
            </Link>

            <!-- Sediakan tautan navigasi. -->
            <Link
                href="/"
                class="text-sm font-medium text-gray-600 underline hover:text-gray-900"
            >
                Beranda
            </Link>
        </div>

        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
        <div
            class="w-full overflow-hidden rounded-xl bg-white px-6 py-6 shadow-md sm:max-w-md sm:px-8"
        >
            <!-- Sisipkan konten default dari pemanggil komponen. -->
            <slot />
        </div>
    </div>
</template>
