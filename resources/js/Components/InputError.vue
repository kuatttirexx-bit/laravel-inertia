<script setup>
defineProps({
    // Terima pesan kesalahan untuk ditampilkan.
    message: {
        // Batasi jenis nilai properti.
        type: String,
    },
});
</script>

<!-- Tampilkan pesan kesalahan validasi. -->
<template>
    <!-- Tampilkan pesan hanya saat tersedia. -->
    <div v-show="message">
        <!-- Tampilkan informasi pendukung bagi pengguna. -->
        <p class="text-sm text-red-600">
            {{ message }}
        </p>
    </div>
</template>
