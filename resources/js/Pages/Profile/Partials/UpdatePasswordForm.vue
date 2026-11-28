<script setup>
// Gunakan komponen pesan validasi.
import InputError from '@/Components/InputError.vue';
// Gunakan komponen label kolom formulir.
import InputLabel from '@/Components/InputLabel.vue';
// Gunakan komponen tombol aksi utama.
import PrimaryButton from '@/Components/PrimaryButton.vue';
// Gunakan komponen kolom teks formulir.
import TextInput from '@/Components/TextInput.vue';
// Gunakan API Inertia untuk useForm.
import { useForm } from '@inertiajs/vue3';
// Gunakan API Vue untuk ref.
import { ref } from 'vue';

// Simpan referensi kolom kata sandi.
const passwordInput = ref(null);
// Simpan referensi kolom kata sandi saat ini.
const currentPasswordInput = ref(null);

// Simpan nilai dan status formulir.
const form = useForm({
    // Siapkan verifikasi kata sandi saat ini.
    current_password: '',
    // Siapkan kolom kata sandi.
    password: '',
    // Siapkan konfirmasi kata sandi.
    password_confirmation: '',
});

// Tangani pembaruan kata sandi akun.
const updatePassword = () => {
    form.put(route('password.update'), {
        // Pertahankan posisi gulir setelah pembaruan.
        preserveScroll: true,
        // Bersihkan nilai setelah penyimpanan berhasil.
        onSuccess: () => form.reset(),
        // Tangani kesalahan dan arahkan fokus ke kolom terkait.
        onError: () => {
            // Periksa kolom yang mengalami kesalahan validasi.
            if (form.errors.password) {
                // Kosongkan nilai formulir yang sensitif.
                form.reset('password', 'password_confirmation');
                // Fokuskan kolom agar pengguna dapat melanjutkan input.
                passwordInput.value.focus();
            }
            // Periksa kolom yang mengalami kesalahan validasi.
            if (form.errors.current_password) {
                // Kosongkan nilai formulir yang sensitif.
                form.reset('current_password');
                // Fokuskan kolom agar pengguna dapat melanjutkan input.
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<!-- Tampilkan formulir pembaruan kata sandi. -->
<template>
    <!-- Kelompokkan konten pada bagian ini. -->
    <section>
        <!-- Tampilkan tajuk dan aksi terkait bagian ini. -->
        <header>
            <!-- Tampilkan judul bagian. -->
            <h2 class="text-lg font-medium text-gray-900">
                Update Password
            </h2>

            <!-- Tampilkan informasi pendukung bagi pengguna. -->
            <p class="mt-1 text-sm text-gray-600">
                Ensure your account is using a long, random password to stay
                secure.
            </p>
        </header>

        <!-- Kirim formulir untuk menyimpan perubahan. -->
        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel for="current_password" value="Current Password" />

                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="current-password"
                />

                <!-- Tampilkan kesalahan validasi untuk data formulir. -->
                <InputError
                    :message="form.errors.current_password"
                    class="mt-2"
                />
            </div>

            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel for="password" value="New Password" />

                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
                />

                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError :message="form.errors.password" class="mt-2" />
            </div>

            <!-- Kelompokkan label, kolom kata sandi, dan validasinya. -->
            <div>
                <!-- Beri label untuk kolom kata sandi. -->
                <InputLabel
                    for="password_confirmation"
                    value="Confirm Password"
                />

                <!-- Sediakan kolom kata sandi. -->
                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-1 block w-full"
                    autocomplete="new-password"
                />

                <!-- Tampilkan kesalahan validasi untuk kata sandi. -->
                <InputError
                    :message="form.errors.password_confirmation"
                    class="mt-2"
                />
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
