<script setup>
// Gunakan komponen AuthenticatedLayout pada halaman ini.
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
// Gunakan komponen formulir penghapusan akun.
import DeleteUserForm from './Partials/DeleteUserForm.vue';
// Gunakan komponen formulir pembaruan kata sandi.
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
// Gunakan komponen formulir pembaruan profil.
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
// Gunakan API Inertia untuk Head.
import { Head } from '@inertiajs/vue3';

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
</script>

<!-- Tampilkan formulir penyuntingan. -->
<template>
    <!-- Atur metadata halaman. -->
    <Head title="Profile" />

    <!-- Bungkus halaman untuk pengguna masuk. -->
    <AuthenticatedLayout>
        <!-- Tampilkan formulir penyuntingan. -->
        <template #header>
            <!-- Tampilkan judul bagian. -->
            <h2
                class="text-xl font-semibold leading-tight text-gray-800"
            >
                Profile
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div
                    class="bg-white p-4 shadow sm:rounded-lg sm:p-8"
                >
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
