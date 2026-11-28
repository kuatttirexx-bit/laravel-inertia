<script setup>
// Gunakan komponen tata letak aplikasi.
import Layout from '../../Layouts/App.vue';
// Gunakan API Inertia untuk Head, Link, router.
import { Head, Link, router } from '@inertiajs/vue3';

// Terima properti yang dikirim komponen induk.
const props = defineProps({
    // Simpan daftar postingan yang ditampilkan.
    posts: {
        // Batasi jenis nilai properti.
        type: Array,
        // Gunakan nilai bawaan saat properti tidak diberikan.
        default: () => [],
    },
});

// Tangani proses deletePost.
function deletePost(id) {
    // Periksa kondisi (window.confirm('Yakin ingin menghapus post ini?')).
    if (window.confirm('Yakin ingin menghapus post ini?')) {
        // Hapus postingan setelah konfirmasi pengguna.
        router.delete(route('posts.destroy', id), { preserveScroll: true });
    }
}
</script>

<!-- Tampilkan daftar postingan. -->
<template>
    <!-- Atur metadata halaman. -->
    <Head title="Posts" />

    <!-- Gunakan kerangka aplikasi untuk halaman ini. -->
    <Layout>
        <!-- Kelompokkan konten pada bagian ini. -->
        <section class="mb-8 rounded-4 bg-primary bg-gradient p-4 p-md-5 text-white shadow-sm">
            <!-- Atur susunan kolom responsif. -->
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-4">
                <!-- Kelompokkan judul dan ringkasan ruang kerja. -->
                <div>
                    <!-- Tampilkan informasi pendukung bagi pengguna. -->
                    <p class="mb-2 small fw-semibold text-white-50 text-uppercase" style="letter-spacing: 0.12em">
                        Ruang kerja Anda
                    </p>
                    <!-- Tampilkan judul bagian. -->
                    <h1 class="mb-2 display-6 fw-bold">Semua posts</h1>
                    <!-- Tampilkan informasi pendukung bagi pengguna. -->
                    <p class="mb-0 text-white-50">
                        Kelola tulisan dan ide Anda dari satu tempat.
                    </p>
                </div>

                <!-- Sejajarkan elemen pada wadah ini. -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Kelompokkan elemen pendukung pada wadah ini. -->
                    <div class="text-md-end">
                        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
                        <div class="fs-4 fw-bold">{{ props.posts.length }}</div>
                        <!-- Kelompokkan elemen pendukung pada wadah ini. -->
                        <div class="small text-white-50">total posts</div>
                    </div>
                    <!-- Arahkan pengguna ke membuat postingan. -->
                    <Link
                        :href="route('posts.create')"
                        class="btn btn-light fw-semibold text-primary"
                    >
                        <!-- Tampilkan teks atau ikon pendamping. -->
                        <span class="me-1" aria-hidden="true">+</span>
                        Buat post
                    </Link>
                </div>
            </div>
        </section>

        <!-- Sejajarkan elemen pada wadah ini. -->
        <div
            v-if="$page.props.flash?.message"
            class="alert alert-success d-flex align-items-center justify-content-between"
            role="status"
        >
            <!-- Tampilkan teks atau ikon pendamping. -->
            <span>{{ $page.props.flash.message }}</span>
            <!-- Jalankan aksi tombol saat dipilih. -->
            <button
                type="button"
                class="btn-close"
                aria-label="Tutup notifikasi"
                data-bs-dismiss="alert"
            ></button>
        </div>

        <!-- Kelompokkan konten pada bagian ini. -->
        <section aria-label="Daftar posts">
            <!-- Tampilkan daftar saat postingan tersedia. -->
            <div v-if="props.posts.length" class="row g-4">
                <!-- Kelompokkan konten pada bagian ini. -->
                <article
                    v-for="(post, index) in props.posts"
                    :key="post.id"
                    class="col-12 col-md-6 col-xl-4"
                >
                    <!-- Kelompokkan informasi dalam kartu. -->
                    <div class="card h-100 border-0 shadow-sm">
                        <!-- Kelompokkan informasi dalam kartu. -->
                        <div class="card-body d-flex flex-column p-4">
                            <!-- Sejajarkan elemen pada wadah ini. -->
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <!-- Tampilkan teks atau ikon pendamping. -->
                                <span class="badge rounded-pill bg-primary-subtle text-primary">
                                    Post {{ String(index + 1).padStart(2, '0') }}
                                </span>
                                <!-- Tampilkan teks atau ikon pendamping. -->
                                <span class="text-muted small">#{{ post.id }}</span>
                            </div>

                            <!-- Tampilkan judul bagian. -->
                            <h2 class="h5 fw-bold text-dark">{{ post.title }}</h2>
                            <!-- Tampilkan informasi pendukung bagi pengguna. -->
                            <p class="mb-4 text-secondary post-content">{{ post.content }}</p>

                            <!-- Sejajarkan elemen pada wadah ini. -->
                            <div class="d-flex gap-2 mt-auto border-top pt-3">
                                <!-- Arahkan pengguna ke menyunting postingan. -->
                                <Link
                                    :href="route('posts.edit', post.id)"
                                    class="btn btn-outline-primary btn-sm"
                                >
                                    Ubah
                                </Link>
                                <!-- Jalankan aksi tombol saat dipilih. -->
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    :aria-label="`Hapus post ${post.title}`"
                                    @click="deletePost(post.id)"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="rounded-4 border border-2 border-dashed bg-white px-4 py-5 text-center">
                <!-- Sejajarkan elemen pada wadah ini. -->
                <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary" style="width: 56px; height: 56px" aria-hidden="true">
                    <!-- Tampilkan ikon antarmuka. -->
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <!-- Gambar bentuk pada ikon SVG. -->
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                </div>
                <!-- Tampilkan judul bagian. -->
                <h2 class="mt-3 h5 fw-bold text-dark">Belum ada post</h2>
                <!-- Tampilkan informasi pendukung bagi pengguna. -->
                <p class="mx-auto mb-4 text-secondary" style="max-width: 28rem">
                    Mulai dengan menambahkan tulisan atau ide pertama Anda.
                </p>
                <!-- Arahkan pengguna ke membuat postingan. -->
                <Link :href="route('posts.create')" class="btn btn-primary">
                    Buat post pertama
                </Link>
            </div>
        </section>
    </Layout>
</template>

/* Atur tampilan isi postingan. */
<style scoped>
/* Gaya untuk .post-content komponen. */
.post-content {
    /* pertahankan format spasi teks. */
    white-space: pre-line;
    /* cegah teks panjang meluber. */
    overflow-wrap: anywhere;
}
</style>
