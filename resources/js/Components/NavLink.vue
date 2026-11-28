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
        ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
        : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out',
);
</script>

<!-- Tampilkan tautan navigasi dengan status aktif. -->
<template>
    <!-- Sediakan tautan navigasi. -->
    <Link :href="href" :class="classes">
        <!-- Sisipkan konten default dari pemanggil komponen. -->
        <slot />
    </Link>
</template>
