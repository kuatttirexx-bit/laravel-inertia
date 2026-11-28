<script setup>
// Gunakan API Vue untuk computed, onMounted, onUnmounted, ref, watch.
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Terima status visibilitas dialog.
    show: {
        // Batasi jenis nilai properti.
        type: Boolean,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: false,
    },
    // Terima batas lebar dialog.
    maxWidth: {
        // Batasi jenis nilai properti.
        type: String,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: '2xl',
    },
    // Tentukan apakah dialog dapat ditutup.
    closeable: {
        // Batasi jenis nilai properti.
        type: Boolean,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: true,
    },
});

// Siapkan pengiriman event ke komponen induk.
const emit = defineEmits(['close']);
// Simpan referensi elemen dialog.
const dialog = ref();
// Lacak visibilitas isi modal.
const showSlot = ref(props.show);

// Reaksi terhadap perubahan nilai yang diamati.
watch(
    () => props.show,
    () => {
        // Periksa kondisi (props.show).
        if (props.show) {
            // Kunci gulir saat dialog terbuka.
            document.body.style.overflow = 'hidden';
            showSlot.value = true;

            // Buka dialog modal di atas halaman.
            dialog.value?.showModal();
        } else {
            // Pulihkan gulir setelah dialog ditutup.
            document.body.style.overflow = '';

            setTimeout(() => {
                // Tutup dialog setelah transisi selesai.
                dialog.value?.close();
                showSlot.value = false;
            }, 200);
        }
    },
);

// Simpan handler untuk menutup dialog.
const close = () => {
    // Pastikan dialog dapat ditutup.
    if (props.closeable) {
        // Beri tahu komponen induk tentang aksi pengguna.
        emit('close');
    }
};

// Tutup panel saat tombol Escape ditekan.
const closeOnEscape = (e) => {
    // Tutup menu ketika pengguna menekan Escape.
    if (e.key === 'Escape') {
        // Cegah perilaku bawaan tombol Escape.
        e.preventDefault();

        // Periksa kondisi (props.show).
        if (props.show) {
            // Tutup dialog jika pengguna meminta penutupan.
            close();
        }
    }
};

// Pasang listener saat komponen ditampilkan.
onMounted(() => document.addEventListener('keydown', closeOnEscape));

// Lepas listener saat komponen dibuang.
onUnmounted(() => {
    // Lepas listener saat komponen tidak lagi aktif.
    document.removeEventListener('keydown', closeOnEscape);

    // Pulihkan gulir setelah dialog ditutup.
    document.body.style.overflow = '';
});

// Pilih kelas lebar dropdown.
const maxWidthClass = computed(() => {
    // Ambil kelas batas lebar dialog yang diminta.
    return {
        // Gunakan batas lebar kecil.
        sm: 'sm:max-w-sm',
        // Gunakan batas lebar sedang.
        md: 'sm:max-w-md',
        // Gunakan batas lebar besar.
        lg: 'sm:max-w-lg',
        // Gunakan batas lebar ekstra besar.
        xl: 'sm:max-w-xl',
        '2xl': 'sm:max-w-2xl',
    }[props.maxWidth];
});
</script>

<!-- Tampilkan dialog modal yang dapat ditutup. -->
<template>
    <!-- Tampilkan dialog modal di atas halaman. -->
    <dialog
        class="z-50 m-0 min-h-full min-w-full overflow-y-auto bg-transparent backdrop:bg-transparent"
        ref="dialog"
    >
        <!-- Sediakan area gulir untuk isi dialog. -->
        <div
            class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
            scroll-region
        >
            <!-- Animasikan perubahan tampilan. -->
            <Transition
                enter-active-class="ease-out duration-300"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="ease-in duration-200"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <!-- Jalankan aksi terkait saat elemen diklik. -->
                <div
                    v-show="show"
                    class="fixed inset-0 transform transition-all"
                    @click="close"
                >
                    <!-- Sediakan area gulir untuk isi dialog. -->
                    <div
                        class="absolute inset-0 bg-gray-500 opacity-75"
                    />
                </div>
            </Transition>

            <!-- Animasikan perubahan tampilan. -->
            <Transition
                enter-active-class="ease-out duration-300"
                enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                enter-to-class="opacity-100 translate-y-0 sm:scale-100"
                leave-active-class="ease-in duration-200"
                leave-from-class="opacity-100 translate-y-0 sm:scale-100"
                leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            >
                <!-- Sediakan area gulir untuk isi dialog. -->
                <div
                    v-show="show"
                    class="mb-6 transform overflow-hidden rounded-lg bg-white shadow-xl transition-all sm:mx-auto sm:w-full"
                    :class="maxWidthClass"
                >
                    <!-- Tampilkan elemen saat panel dibuka. -->
                    <slot v-if="showSlot" />
                </div>
            </Transition>
        </div>
    </dialog>
</template>
