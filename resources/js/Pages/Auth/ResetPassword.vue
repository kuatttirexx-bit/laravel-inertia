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

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Siapkan kolom alamat email.
    email: {
        // Batasi jenis nilai properti.
        type: String,
        // Wajibkan properti ini dari pemanggil.
        required: true,
    },
    // Siapkan token reset kata sandi.
    token: {
        // Batasi jenis nilai properti.
        type: String,
        // Wajibkan properti ini dari pemanggil.
        required: true,
    },
});

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan token reset kata sandi.
    token: props.token,
    // Siapkan kolom alamat email.
    email: props.email,
    // Siapkan kolom kata sandi.
    password: '',
    // Siapkan konfirmasi kata sandi.
    password_confirmation: '',
});

// Kirim data formulir setelah validasi.
const submit = () => {
    form.post(route('password.store'), {
        // Bersihkan nilai sensitif setelah permintaan selesai.
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<!-- Tampilkan formulir reset kata sandi. -->
<template>
    <!-- Bungkus konten dengan tata letak halaman tamu. -->
    <GuestLayout>
        <!-- Atur metadata halaman. -->
        <Head title="Reset Password" />

        <!-- Kirim kata sandi baru untuk disimpan. -->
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

            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div class="mt-4">
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel for="password" value="Password" />

                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                />

                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div class="mt-4">
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel
                    for="password_confirmation"
                    value="Confirm Password"
                />

                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError
                    class="mt-2"
                    :message="form.errors.password_confirmation"
                />
            </div>

            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="mt-4 flex items-center justify-end">
                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Reset Password
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
