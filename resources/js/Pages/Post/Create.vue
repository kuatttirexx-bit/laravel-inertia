<script setup>
// import layout component
// Gunakan komponen tata letak aplikasi.
import Layout from '../../Layouts/App.vue';

// receive validation errors from controller (if any)
defineProps({
  // Terima kesalahan validasi dari server.
  errors: Object
});

// Gunakan API Vue untuk reactive.
import { reactive } from 'vue';
// Gunakan API Inertia untuk router.
import { router } from '@inertiajs/vue3';

// reactive state for the post form
// Simpan data postingan yang sedang disunting.
const post = reactive({
   // Siapkan data postingan untuk formulir.
  title: '',
  // Siapkan isi postingan.
  content: ''
});

// submit handler
// Tangani proses storePost.
function storePost() {
  // Kirim data postingan untuk disimpan.
  router.post('/posts', post);
}
</script>

<!-- Tampilkan formulir pembuatan postingan. -->
<template>
  <!-- Gunakan kerangka aplikasi untuk halaman ini. -->
  <Layout>
    <!-- Kelompokkan informasi dalam kartu. -->
    <div class="card border-0 rounded shadow">
      <!-- Kelompokkan informasi dalam kartu. -->
      <div class="card-body">
        <!-- Tampilkan judul bagian. -->
        <h4 class="mb-3">TAMBAH POST</h4>
        <!-- Pisahkan bagian formulir secara visual. -->
        <hr />
        <!-- Kirim formulir untuk menyimpan postingan. -->
        <form @submit.prevent="storePost">
          <!-- Kelompokkan label dan kolom judul postingan. -->
          <div class="mb-3">
            <!-- Jelaskan kolom judul postingan. -->
            <label class="form-label">TITLE POST</label>
            <!-- Masukkan teks formulir. -->
            <input
              type="text"
              class="form-control"
              v-model="post.title"
              placeholder="Masukkan Title Post"
            />
            <!-- Tampilkan pesan saat validasi kolom gagal. -->
            <div v-if="errors.title" class="mt-2 alert alert-danger">
              {{ errors.title }}
            </div>
          </div>

          <!-- Kelompokkan label dan kolom isi postingan. -->
          <div class="mb-3">
            <!-- Jelaskan kolom isi postingan. -->
            <label class="form-label">CONTENT</label>
            <!-- Masukkan nilai formulir. -->
            <textarea
              class="form-control"
              rows="5"
              v-model="post.content"
              placeholder="Masukkan Content Post"
            ></textarea>
            <!-- Tampilkan pesan saat validasi kolom gagal. -->
            <div v-if="errors.content" class="mt-2 alert alert-danger">
              {{ errors.content }}
            </div>
          </div>

          <!-- Kelompokkan elemen pendukung pada wadah ini. -->
          <div class="mb-3">
            <!-- Simpan postingan yang telah diisi. -->
            <button type="submit" class="btn btn-primary btn-md shadow-sm me-2">
              SIMPAN
            </button>
            <!-- Kosongkan kembali kolom formulir. -->
            <button type="reset" class="btn btn-warning btn-md shadow-sm">
              RESET
            </button>
          </div>
        </form>
      </div>
    </div>
  </Layout>
</template>
