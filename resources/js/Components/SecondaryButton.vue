<script setup>
defineProps({
    // Batasi jenis nilai properti.
    type: {
        // Batasi jenis nilai properti.
        type: String,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: 'button',
    },
});
</script>

<!-- Tampilkan tombol aksi sekunder. -->
<template>
    <!-- Kirim formulir melalui tombol ini. -->
    <button
        :type="type"
        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25"
    >
        <!-- Sisipkan konten default dari pemanggil komponen. -->
        <slot />
    </button>
</template>
