<script setup>

// import layout app

// Gunakan komponen tata letak aplikasi.
import Layout from '../../Layouts/App.vue'

// get props "post" dan "errors" dari controller

// Terima properti yang dikirim komponen induk.
const props = defineProps({

    // Simpan data postingan pada formulir.
    post: Object,
    // Terima kesalahan validasi dari server.
    errors: Object

});

// import reactive

// Gunakan API Vue untuk reactive.
import { reactive } from 'vue'

// import router

// Gunakan API Inertia untuk router.
import { router } from '@inertiajs/vue3'

//state posts

// Simpan data postingan yang sedang disunting.
const post = reactive({

 // Siapkan data postingan untuk formulir.
title: props.post.title,

// Siapkan isi postingan.
content: props.post.content

})

//function updatePost

// Tangani proses updatePost.
function updatePost() {

//send data to server

router.put(`/posts/${props.post.id}`, post)

}

</script>

<!-- Tampilkan formulir penyuntingan. -->
<template>

<!-- Gunakan kerangka aplikasi untuk halaman ini. -->
<Layout>

<!-- Kelompokkan informasi dalam kartu. -->
<div class="card border-0 rounded shadow">

<!-- Kelompokkan informasi dalam kartu. -->
<div class="card-body">

<!-- Tampilkan judul bagian. -->
<h4>EDIT POST</h4>
<!-- Pisahkan bagian formulir secara visual. -->
<hr>

<!-- Kirim formulir untuk menyimpan perubahan. -->
<form @submit.prevent="updatePost">

<!-- Kelompokkan label dan kolom judul postingan. -->
<div class="mb-3">

<!-- Jelaskan kolom judul postingan. -->
<label class="form-label">TITLE POST</label>

<!-- Masukkan teks formulir. -->
<input type="text" class="form-control" v-model="post.title"
placeholder="Masukkan Title Post">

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
<textarea class="form-control" rows="5" v-model="post.content"
placeholder="Masukkan Content Post"></textarea>

<!-- Tampilkan pesan saat validasi kolom gagal. -->
<div v-if="errors.content" class="mt-2 alert alert-danger">

{{ errors.content }}

</div>

</div>

<!-- Kelompokkan elemen pendukung pada wadah ini. -->
<div class="mb-3">

<!-- Kirim formulir melalui tombol ini. -->
<button type="submit" class="btn btn-primary btn-md shadow-sm me-
2">UPDATE</button>

<!-- Kosongkan kembali kolom formulir. -->
<button type="reset" class="btn btn-warning btn-md shadow-
sm">RESET</button>
</div>

</form>

</div>

</div> 
</Layout> 
</template>