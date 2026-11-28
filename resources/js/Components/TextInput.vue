<script setup>
// Gunakan API Vue untuk onMounted, ref.
import { onMounted, ref } from 'vue';

// Ikat model input ke nilai yang diterima.
const model = defineModel({
    // Batasi jenis nilai properti.
    type: String,
    // Wajibkan properti ini dari pemanggil.
    required: true,
});

// Simpan referensi elemen input.
const input = ref(null);

// Pasang listener saat komponen ditampilkan.
onMounted(() => {
    // Fokuskan input hanya jika atribut autofocus aktif.
    if (input.value.hasAttribute('autofocus')) {
        // Fokuskan kolom agar pengguna dapat melanjutkan input.
        input.value.focus();
    }
});

// Sediakan metode fokus untuk pemanggil komponen.
defineExpose({ focus: () => input.value.focus() });
</script>

<!-- Tampilkan kolom teks yang terikat ke formulir. -->
<template>
    <!-- Masukkan nilai formulir. -->
    <input
        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        v-model="model"
        ref="input"
    />
</template>
