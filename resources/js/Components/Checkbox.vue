<script setup>
// Gunakan API Vue untuk computed.
import { computed } from 'vue';

// Siapkan pengiriman event ke komponen induk.
const emit = defineEmits(['update:checked']);

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Terima status pilihan checkbox.
    checked: {
        // Batasi jenis nilai properti.
        type: [Array, Boolean],
        // Wajibkan properti ini dari pemanggil.
        required: true,
    },
    // Terima nilai yang ditampilkan pada komponen.
    value: {
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: null,
    },
});

// Simpan nilai checkbox yang disinkronkan.
const proxyChecked = computed({
    get() {
        // Kembalikan status checkbox yang tersinkron.
        return props.checked;
    },

    set(val) {
        // Beri tahu komponen induk tentang aksi pengguna.
        emit('update:checked', val);
    },
});
</script>

<!-- Tampilkan pilihan centang yang tersinkron. -->
<template>
    <!-- Pilih opsi untuk formulir. -->
    <input
        type="checkbox"
        :value="value"
        v-model="proxyChecked"
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
    />
</template>
