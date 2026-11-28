<script setup>
// Gunakan API Inertia untuk Link, usePage.
import { Link, usePage } from '@inertiajs/vue3';

// Baca data halaman yang dibagikan Inertia.
const page = usePage();
</script>

<!-- Tampilkan kerangka aplikasi. -->
<template>
    <!-- Satukan navigasi utama dan area konten. -->
    <div>
        <!-- Sediakan navigasi antarbagian aplikasi. -->
        <nav class="navbar navbar-expand-md fixed-top border-bottom bg-white shadow-sm">
            <!-- Batasi lebar konten dan ratakan ke tengah. -->
            <div class="container">
                <!-- Arahkan pengguna ke halaman awal. -->
                <Link
                    class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark"
                    :href="route('welcome')"
                >
                    <!-- Tampilkan teks atau ikon pendamping. -->
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white" style="width: 36px; height: 36px">
                        P
                    </span>
                    PostSpace
                </Link>

                <!-- Jalankan aksi tombol saat dipilih. -->
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavigation"
                    aria-controls="mainNavigation"
                    aria-expanded="false"
                    aria-label="Buka navigasi"
                >
                    <!-- Tampilkan teks atau ikon pendamping. -->
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Atur wadah navigasi utama. -->
                <div class="collapse navbar-collapse" id="mainNavigation">
                    <!-- Daftarkan pilihan navigasi. -->
                    <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-md-4">
                        <!-- Tampilkan kontrol untuk pengguna masuk. -->
                        <li v-if="page.props.auth?.user" class="nav-item">
                            <!-- Arahkan pengguna ke daftar postingan. -->
                            <Link class="nav-link" :href="route('posts.index')">
                                Posts
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Sejajarkan elemen pada wadah ini. -->
                <div class="d-flex align-items-center gap-2 ms-auto ms-md-3">
                    <!-- Tampilkan kontrol untuk pengguna masuk. -->
                    <template v-if="page.props.auth?.user">
                        <!-- Tampilkan teks atau ikon pendamping. -->
                        <span class="d-none d-sm-inline text-secondary small">
                            {{ page.props.auth.user.name }}
                        </span>
                        <!-- Arahkan pengguna ke mengakhiri sesi. -->
                        <Link
                            class="btn btn-outline-danger btn-sm"
                            :href="route('logout')"
                            method="post"
                            as="button"
                        >
                            Keluar
                        </Link>
                    </template>

                    <template v-else>
                        <!-- Arahkan pengguna ke halaman masuk. -->
                        <Link class="btn btn-outline-primary btn-sm" :href="route('login')">
                            Masuk
                        </Link>
                        <!-- Arahkan pengguna ke halaman pendaftaran. -->
                        <Link class="btn btn-primary btn-sm" :href="route('register')">
                            Daftar
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <main class="container app-content py-4">
            <slot />
        </main>
    </div>
</template>

/* Atur tata letak konten halaman. */
<style scoped>
/* Gaya untuk .app-content komponen. */
.app-content {
    /* atur jarak atas. */
    margin-top: 5rem;
}
</style>
