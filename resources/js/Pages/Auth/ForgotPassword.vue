<script setup>
// Gunakan komponen tata letak halaman tamu.
import GuestLayout from '@/Layouts/GuestLayout.vue';
// Gunakan komponen pesan validasi.
import InputError from '@/Components/InputError.vue';
// Gunakan komponen label kolom formulir.
import InputLabel from '@/Components/InputLabel.vue';
// Gunakan komponen tombol aksi utama.
import PrimaryButton from '@/Components/PrimaryButton.vue';
// Gunakan komponen kolom teks formulir.
import TextInput from '@/Components/TextInput.vue';
// Gunakan API Inertia untuk Head, useForm.
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    // Simpan status atau pemberitahuan dari server.
    status: {
        // Batasi jenis nilai properti.
        type: String,
    },
});

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan kolom alamat email.
    email: '',
});

// Kirim data formulir setelah validasi.
const submit = () => {
    // Minta tautan reset kata sandi.
    form.post(route('password.email'));
};
</script>

<!-- Tampilkan permintaan tautan reset kata sandi. -->
<template>
    <!-- Bungkus konten dengan tata letak halaman tamu. -->
    <GuestLayout>
        <!-- Atur metadata halaman. -->
        <Head title="Forgot Password" />

        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
        <div class="mb-4 text-sm text-gray-600">
            Forgot your password? No problem. Just let us know your email
            address and we will email you a password reset link that will allow
            you to choose a new one.
        </div>

        <!-- Tampilkan pemberitahuan saat tersedia. -->
        <div
            v-if="status"
            class="mb-4 text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <!-- Kirim permintaan tautan reset kata sandi. -->
        <form @submit.prevent="submit">
            <!-- Kelompokkan label, kolom email, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom email. -->
                <InputLabel for="email" value="Email" />

                <!-- Sediakan kolom email. -->
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <!-- Tampilkan kesalahan validasi untuk alamat email. -->
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="mt-4 flex items-center justify-end">
                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Email Password Reset Link
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
