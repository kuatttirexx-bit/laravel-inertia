<script setup>
// Gunakan API Vue untuk computed.
import { computed } from 'vue';
// Gunakan komponen tata letak halaman tamu.
import GuestLayout from '@/Layouts/GuestLayout.vue';
// Gunakan komponen tombol aksi utama.
import PrimaryButton from '@/Components/PrimaryButton.vue';
// Gunakan API Inertia untuk Head, Link, useForm.
import { Head, Link, useForm } from '@inertiajs/vue3';

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Simpan status atau pemberitahuan dari server.
    status: {
        // Batasi jenis nilai properti.
        type: String,
    },
});

// Simpan nilai dan status formulir.
const form = useForm({});

// Kirim data formulir setelah validasi.
const submit = () => {
    // Minta pengiriman ulang tautan verifikasi.
    form.post(route('verification.send'));
};

// Periksa apakah tautan verifikasi telah dikirim.
const verificationLinkSent = computed(
    () => props.status === 'verification-link-sent',
);
</script>

<!-- Tampilkan verifikasi alamat email. -->
<template>
    <!-- Bungkus konten dengan tata letak halaman tamu. -->
    <GuestLayout>
        <!-- Atur metadata halaman. -->
        <Head title="Email Verification" />

        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
        <div class="mb-4 text-sm text-gray-600">
            Thanks for signing up! Before getting started, could you verify your
            email address by clicking on the link we just emailed to you? If you
            didn't receive the email, we will gladly send you another.
        </div>

        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
        <div
            class="mb-4 text-sm font-medium text-green-600"
            v-if="verificationLinkSent"
        >
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <!-- Kirim permintaan tautan verifikasi ulang. -->
        <form @submit.prevent="submit">
            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="mt-4 flex items-center justify-between">
                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Resend Verification Email
                </PrimaryButton>

                <!-- Arahkan pengguna ke mengakhiri sesi. -->
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >Log Out</Link
                >
            </div>
        </form>
    </GuestLayout>
</template>
