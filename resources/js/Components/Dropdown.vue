<script setup>
// Gunakan API Vue untuk computed, onMounted, onUnmounted, ref.
import { computed, onMounted, onUnmounted, ref } from 'vue';

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Terima posisi perataan menu.
    align: {
        // Batasi jenis nilai properti.
        type: String,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: 'right',
    },
    // Terima ukuran lebar menu.
    width: {
        // Batasi jenis nilai properti.
        type: String,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: '48',
    },
    // Terima kelas gaya untuk isi menu.
    contentClasses: {
        // Batasi jenis nilai properti.
        type: String,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: 'py-1 bg-white',
    },
});

// Tutup panel saat tombol Escape ditekan.
const closeOnEscape = (e) => {
    // Tutup menu ketika pengguna menekan Escape.
    if (open.value && e.key === 'Escape') {
        open.value = false;
    }
};

// Pasang listener saat komponen ditampilkan.
onMounted(() => document.addEventListener('keydown', closeOnEscape));
// Lepas listener saat komponen dibuang.
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

// Pilih kelas lebar dropdown.
const widthClass = computed(() => {
    // Ambil kelas lebar menu yang diminta.
    return {
        48: 'w-48',
    }[props.width.toString()];
});

// Sesuaikan posisi dropdown dengan arah perataan.
const alignmentClasses = computed(() => {
    // Periksa kondisi (props.align === 'left').
    if (props.align === 'left') {
        // Letakkan menu di sisi kiri pemicu.
        return 'ltr:origin-top-left rtl:origin-top-right start-0';
    } else if (props.align === 'right') {
        // Letakkan menu di sisi kanan pemicu.
        return 'ltr:origin-top-right rtl:origin-top-left end-0';
    } else {
        // Ratakan menu terhadap tengah pemicu.
        return 'origin-top';
    }
});

// Lacak status buka-tutup menu.
const open = ref(false);
</script>

<!-- Tampilkan menu dropdown interaktif. -->
<template>
    <!-- Kelompokkan elemen pendukung pada wadah ini. -->
    <div class="relative">
        <!-- Buka atau tutup menu saat pemicu diklik. -->
        <div @click="open = !open">
            <!-- Sisipkan konten trigger dari pemanggil komponen. -->
            <slot name="trigger" />
        </div>

        <!-- Full Screen Dropdown Overlay -->
        <!-- Tutup menu setelah area ini diklik. -->
        <div
            v-show="open"
            class="fixed inset-0 z-40"
            @click="open = false"
        ></div>

        <!-- Animasikan perubahan tampilan. -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
        >
            <!-- Tutup menu setelah area ini diklik. -->
            <div
                v-show="open"
                class="absolute z-50 mt-2 rounded-md shadow-lg"
                :class="[widthClass, alignmentClasses]"
                style="display: none"
                @click="open = false"
            >
                <!-- Kelompokkan elemen pendukung pada wadah ini. -->
                <div
                    class="rounded-md ring-1 ring-black ring-opacity-5"
                    :class="contentClasses"
                >
                    <!-- Sisipkan konten content dari pemanggil komponen. -->
                    <slot name="content" />
                </div>
            </div>
        </Transition>
    </div>
</template>
