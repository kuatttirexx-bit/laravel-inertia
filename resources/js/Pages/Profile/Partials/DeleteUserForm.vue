<script setup>
// Gunakan komponen tombol aksi berisiko.
import DangerButton from '@/Components/DangerButton.vue';
// Gunakan komponen pesan validasi.
import InputError from '@/Components/InputError.vue';
// Gunakan komponen label kolom formulir.
import InputLabel from '@/Components/InputLabel.vue';
// Gunakan komponen dialog modal.
import Modal from '@/Components/Modal.vue';
// Gunakan komponen tombol aksi sekunder.
import SecondaryButton from '@/Components/SecondaryButton.vue';
// Gunakan komponen kolom teks formulir.
import TextInput from '@/Components/TextInput.vue';
// Gunakan API Inertia untuk useForm.
import { useForm } from '@inertiajs/vue3';
// Gunakan API Vue untuk nextTick, ref.
import { nextTick, ref } from 'vue';

// Simpan status dialog konfirmasi penghapusan.
const confirmingUserDeletion = ref(false);
// Simpan referensi kolom kata sandi.
const passwordInput = ref(null);

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan kolom kata sandi.
    password: '',
});

// Buka konfirmasi sebelum akun dihapus.
const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;

    // Fokuskan kolom agar pengguna dapat melanjutkan input.
    nextTick(() => passwordInput.value.focus());
};

// Tangani penghapusan akun.
const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        // Pertahankan posisi gulir setelah pembaruan.
        preserveScroll: true,
        // Bersihkan nilai setelah penyimpanan berhasil.
        onSuccess: () => closeModal(),
        // Fokuskan kolom agar pengguna dapat melanjutkan input.
        onError: () => passwordInput.value.focus(),
        // Bersihkan nilai sensitif setelah permintaan selesai.
        onFinish: () => form.reset(),
    });
};

// Tutup dialog dan bersihkan formulir.
const closeModal = () => {
    confirmingUserDeletion.value = false;

    // Bersihkan pesan validasi sebelumnya.
    form.clearErrors();
    // Kosongkan nilai formulir yang sensitif.
    form.reset();
};
</script>

<!-- Tampilkan konfirmasi penghapusan akun. -->
<template>
    <!-- Kelompokkan konten pada bagian ini. -->
    <section class="space-y-6">
        <!-- Tampilkan tajuk dan aksi terkait bagian ini. -->
        <header>
            <!-- Tampilkan judul bagian. -->
            <h2 class="text-lg font-medium text-gray-900">
                Delete Account
            </h2>

            <!-- Tampilkan informasi pendukung bagi pengguna. -->
            <p class="mt-1 text-sm text-gray-600">
                Once your account is deleted, all of its resources and data will
                be permanently deleted. Before deleting your account, please
                download any data or information that you wish to retain.
            </p>
        </header>

        <!-- Tampilkan tombol untuk aksi berisiko. -->
        <DangerButton @click="confirmUserDeletion">Delete Account</DangerButton>

        <!-- Tampilkan dialog untuk konfirmasi atau input. -->
        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <!-- Kelompokkan elemen pendukung pada wadah ini. -->
            <div class="p-6">
                <!-- Tampilkan judul bagian. -->
                <h2
                    class="text-lg font-medium text-gray-900"
                >
                    Are you sure you want to delete your account?
                </h2>

                <!-- Tampilkan informasi pendukung bagi pengguna. -->
                <p class="mt-1 text-sm text-gray-600">
                    Once your account is deleted, all of its resources and data
                    will be permanently deleted. Please enter your password to
                    confirm you would like to permanently delete your account.
                </p>

                <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
                <div class="mt-6">
                    <!-- Beri label untuk kolom kata sandi. -->
                    <InputLabel
                        for="password"
                        value="Password"
                        class="sr-only"
                    />

                    <!-- Sediakan kolom kata sandi. -->
                    <TextInput
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="mt-1 block w-3/4"
                        placeholder="Password"
                        @keyup.enter="deleteUser"
                    />

                    <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                    <InputError :message="form.errors.password" class="mt-2" />
                </div>

                <!-- Sejajarkan elemen pada wadah ini. -->
                <div class="mt-6 flex justify-end">
                    <!-- Tampilkan tombol aksi sekunder. -->
                    <SecondaryButton @click="closeModal">
                        Cancel
                    </SecondaryButton>

                    <!-- Tampilkan tombol untuk aksi berisiko. -->
                    <DangerButton
                        class="ms-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        Delete Account
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </section>
</template>
