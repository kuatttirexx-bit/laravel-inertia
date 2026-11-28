<script setup>
defineProps({
    // Terima nilai yang ditampilkan pada komponen.
    value: {
        // Batasi jenis nilai properti.
        type: String,
    },
});
</script>

<!-- Tampilkan label kolom formulir. -->
<template>
    <!-- Jelaskan kolom yang harus diisi. -->
    <label class="block text-sm font-medium text-gray-700">
        <!-- Tampilkan elemen saat kondisinya terpenuhi. -->
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
