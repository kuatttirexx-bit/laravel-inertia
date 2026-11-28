<script setup>
// Gunakan komponen pesan validasi.
import InputError from '@/Components/InputError.vue';
// Gunakan komponen label kolom formulir.
import InputLabel from '@/Components/InputLabel.vue';
// Gunakan komponen tombol aksi utama.
import PrimaryButton from '@/Components/PrimaryButton.vue';
// Gunakan komponen kolom teks formulir.
import TextInput from '@/Components/TextInput.vue';
// Gunakan API Inertia untuk Link, useForm, usePage.
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    // Periksa apakah akun wajib memverifikasi email.
    mustVerifyEmail: {
        // Batasi jenis nilai properti.
        type: Boolean,
    },
    // Simpan status atau pemberitahuan dari server.
    status: {
        // Batasi jenis nilai properti.
        type: String,
    },
});

// Simpan data pengguna saat ini.
const user = usePage().props.auth.user;

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan nama profil.
    name: user.name,
    // Siapkan kolom alamat email.
    email: user.email,
});
</script>

<!-- Tampilkan formulir pembaruan profil. -->
<template>
    <!-- Kelompokkan konten pada bagian ini. -->
    <section>
        <!-- Tampilkan tajuk dan aksi terkait bagian ini. -->
        <header>
            <!-- Tampilkan judul bagian. -->
            <h2 class="text-lg font-medium text-gray-900">
                Profile Information
            </h2>

            <!-- Tampilkan informasi pendukung bagi pengguna. -->
            <p class="mt-1 text-sm text-gray-600">
                Update your account's profile information and email address.
            </p>
        </header>

        <!-- Kirim formulir untuk menyimpan perubahan. -->
        <form
            @submit.prevent="form.patch(route('profile.update'))"
            class="mt-6 space-y-6"
        >
            <!-- Kelompokkan label, kolom nama pengguna, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom nama pengguna. -->
                <InputLabel for="name" value="Name" />

                <!-- Sediakan kolom nama pengguna. -->
                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <!-- Tampilkan kesalahan validasi untuk nama pengguna. -->
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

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
                    autocomplete="username"
                />

                <!-- Tampilkan kesalahan validasi untuk alamat email. -->
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <!-- Tampilkan kontrol untuk pengguna masuk. -->
            <div v-if="mustVerifyEmail && user.email_verified_at === null">
                <!-- Tampilkan informasi pendukung bagi pengguna. -->
                <p class="mt-2 text-sm text-gray-800">
                    Your email address is unverified.
                    <!-- Sediakan tautan navigasi. -->
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Click here to re-send the verification email.
                    </Link>
                </p>

                <!-- Kelompokkan elemen pendukung pada wadah ini. -->
                <div
                    v-show="status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-green-600"
                >
                    A new verification link has been sent to your email address.
                </div>
            </div>

            <!-- Sejajarkan elemen pada wadah ini. -->
            <div class="flex items-center gap-4">
                <!-- Tampilkan tombol aksi utama formulir. -->
                <PrimaryButton :disabled="form.processing">Save</PrimaryButton>

                <!-- Animasikan perubahan tampilan. -->
                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <!-- Tampilkan informasi pendukung bagi pengguna. -->
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-gray-600"
                    >
                        Saved.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
