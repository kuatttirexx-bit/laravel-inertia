<script setup>
// Gunakan API Vue untuk computed.
import { computed } from 'vue';
// Gunakan API Inertia untuk Link.
import { Link } from '@inertiajs/vue3';

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Terima tujuan navigasi dari pemanggil.
    href: {
        // Batasi jenis nilai properti.
        type: String,
        // Wajibkan properti ini dari pemanggil.
        required: true,
    },
    // Tentukan apakah tautan sedang aktif.
    active: {
        // Batasi jenis nilai properti.
        type: Boolean,
    },
});

// Simpan kelas keadaan tautan aktif.
const classes = computed(() =>
    props.active
        ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-indigo-400 text-start text-base font-medium text-indigo-700 bg-indigo-50 focus:outline-none focus:text-indigo-800 focus:bg-indigo-100 focus:border-indigo-700 transition duration-150 ease-in-out'
        : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out',
);
</script>

<!-- Tampilkan tautan navigasi untuk layar kecil. -->
<template>
    <!-- Sediakan tautan navigasi. -->
    <Link :href="href" :class="classes">
        <!-- Sisipkan konten default dari pemanggil komponen. -->
        <slot />
    </Link>
</template>
