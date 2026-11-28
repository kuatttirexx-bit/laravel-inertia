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

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan kolom kata sandi.
    password: '',
});

// Kirim data formulir setelah validasi.
const submit = () => {
    form.post(route('password.confirm'), {
        // Bersihkan nilai sensitif setelah permintaan selesai.
        onFinish: () => form.reset(),
    });
};
</script>

<!-- Tampilkan konfirmasi kata sandi. -->
<template>
    <!-- Bungkus konten dengan tata letak halaman tamu. -->
    <GuestLayout>
        <!-- Atur metadata halaman. -->
        <Head title="Confirm Password" />

        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
        <div class="mb-4 text-sm text-gray-600">
            This is a secure area of the application. Please confirm your
            password before continuing.
        </div>

        <!-- Kirim kata sandi untuk mengonfirmasi sesi. -->
        <form @submit.prevent="submit">
            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel for="password" value="Password" />
                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    autofocus
                />
                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="mt-4 flex justify-end">
                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Confirm
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
