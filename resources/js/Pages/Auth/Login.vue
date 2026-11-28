<script setup>
// Gunakan komponen opsi centang formulir.
import Checkbox from '@/Components/Checkbox.vue';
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
// Gunakan API Inertia untuk Head, Link, useForm.
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    // Tentukan apakah tautan reset kata sandi tersedia.
    canResetPassword: {
        // Batasi jenis nilai properti.
        type: Boolean,
    },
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
    // Siapkan kolom kata sandi.
    password: '',
    // Siapkan preferensi sesi masuk.
    remember: false,
});

// Kirim data formulir setelah validasi.
const submit = () => {
    form.post(route('login'), {
        // Bersihkan nilai sensitif setelah permintaan selesai.
        onFinish: () => form.reset('password'),
    });
};
</script>

<!-- Tampilkan formulir masuk. -->
<template>
    <!-- Bungkus konten dengan tata letak halaman tamu. -->
    <GuestLayout>
        <!-- Atur metadata halaman. -->
        <Head title="Log in" />

        <!-- Tampilkan pemberitahuan server jika tersedia. -->
        <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <!-- Kirim kredensial untuk masuk. -->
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
                    autocomplete="current-password"
                />

                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <!-- Kelompokkan label dan kolom kolom formulir. -->
            <div class="mt-4 block">
                <!-- Jelaskan kolom yang harus diisi. -->
                <label class="flex items-center">
                    <!-- Tampilkan pilihan centang formulir. -->
                    <Checkbox name="remember" v-model:checked="form.remember" />
                    <!-- Tampilkan teks atau ikon pendamping. -->
                    <span class="ms-2 text-sm text-gray-600"
                        >Remember me</span
                    >
                </label>
            </div>

            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="mt-4 flex items-center justify-end">
                <!-- Sediakan tautan navigasi. -->
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Forgot your password?
                </Link>

                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton
                    class="ms-4"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Log in
                </PrimaryButton>
            </div>

            <!-- Tampilkan informasi pendukung bagi pengguna. -->
            <p class="mt-6 text-center text-sm text-gray-600">
                Belum punya akun?
                <!-- Arahkan pengguna ke halaman pendaftaran. -->
                <Link
                    :href="route('register')"
                    class="font-medium text-indigo-600 underline hover:text-indigo-800"
                >
                    Daftar
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>
