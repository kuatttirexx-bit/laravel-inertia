<script setup>
// Gunakan API Inertia untuk Link.
import { Link } from '@inertiajs/vue3';

defineProps({
    // Terima tujuan navigasi dari pemanggil.
    href: {
        // Batasi jenis nilai properti.
        type: String,
        // Wajibkan properti ini dari pemanggil.
        required: true,
    },
});
</script>

<!-- Tampilkan tautan dalam menu dropdown. -->
<template>
    <!-- Sediakan tautan navigasi. -->
    <Link
        :href="href"
        class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 transition duration-150 ease-in-out hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
    >
        <!-- Sisipkan konten default dari pemanggil komponen. -->
        <slot />
    </Link>
</template>
