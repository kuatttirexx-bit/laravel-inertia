<script setup>
// Gunakan API Inertia untuk Head, Link, usePage.
import { Head, Link, usePage } from '@inertiajs/vue3';

// Baca data halaman yang dibagikan Inertia.
const page = usePage();
// Simpan status autentikasi pengguna.
const isAuthenticated = Boolean(page.props.auth?.user);
</script>

<!-- Tampilkan halaman sambutan. -->
<template>
    <!-- Atur metadata halaman. -->
    <Head title="Beranda" />

    <!-- Tampilkan konten utama halaman. -->
    <main class="min-h-screen overflow-hidden bg-slate-50 text-slate-900">
        <!-- Tampilkan tajuk dan aksi terkait bagian ini. -->
        <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
            <!-- Sediakan tautan navigasi. -->
            <Link href="/" class="flex items-center gap-3 no-underline">
                <!-- Tampilkan teks atau ikon pendamping. -->
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white shadow-sm">
                    P
                </span>
                <!-- Tampilkan teks atau ikon pendamping. -->
                <span class="text-lg font-bold tracking-tight text-slate-900">
                    PostSpace
                </span>
            </Link>

            <!-- Sediakan navigasi antarbagian aplikasi. -->
            <nav class="flex items-center gap-3">
                <!-- Tampilkan kontrol untuk pengguna masuk. -->
                <template v-if="isAuthenticated">
                    <!-- Arahkan pengguna ke daftar postingan. -->
                    <Link
                        :href="route('posts.index')"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white no-underline shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Buka posts
                    </Link>
                </template>
                <template v-else>
                    <Link
                        :href="route('login')"
                        class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-700 no-underline transition hover:bg-white hover:text-indigo-700"
                    >
                        Masuk
                    </Link>
                    <Link
                        :href="route('register')"
                        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white no-underline shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Daftar
                    </Link>
                </template>
            </nav>
        </header>

        <section class="relative mx-auto grid max-w-7xl items-center gap-14 px-6 pb-20 pt-12 sm:pt-20 lg:grid-cols-2 lg:px-8 lg:pb-28">
            <div class="relative z-10">
                <p class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-widest text-indigo-700 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Ruang kerja untuk ide Anda
                </p>

                <h1 class="mt-7 max-w-2xl text-5xl font-bold leading-tight tracking-tight text-slate-950 sm:text-6xl">
                    Ide bagus layak
                    <span class="text-indigo-600">ditata dengan baik.</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                    Simpan, kelola, dan kembangkan tulisan Anda dalam satu tempat.
                    Mulai dengan membuat akun atau masuk untuk melanjutkan.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-3">
                    <!-- Tampilkan kontrol untuk pengguna masuk. -->
                    <Link
                        v-if="isAuthenticated"
                        :href="route('posts.index')"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white no-underline shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Lihat posts
                        <span aria-hidden="true">&rarr;</span>
                    </Link>
                    <template v-else>
                        <Link
                            :href="route('register')"
                            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white no-underline shadow-lg shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Mulai sekarang
                            <!-- Tampilkan teks atau ikon pendamping. -->
                            <span aria-hidden="true">&rarr;</span>
                        </Link>
                        <Link
                            :href="route('login')"
                            class="rounded-xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-semibold text-slate-700 no-underline transition hover:border-indigo-200 hover:text-indigo-700"
                        >
                            Saya sudah punya akun
                        </Link>
                    </template>
                </div>

                <div class="mt-10 flex items-center gap-3 text-sm text-slate-500">
                    <div class="flex -space-x-2" aria-hidden="true">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-50 bg-indigo-100 text-xs font-bold text-indigo-700">T</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-50 bg-emerald-100 text-xs font-bold text-emerald-700">I</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-slate-50 bg-amber-100 text-xs font-bold text-amber-700">K</span>
                    </div>
                    <span>Mulai tulis dan kelola posts Anda sendiri.</span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:ml-auto">
                <div class="absolute -left-10 -top-10 h-40 w-40 rounded-full bg-indigo-200/60 blur-3xl"></div>
                <div class="absolute -bottom-12 -right-8 h-48 w-48 rounded-full bg-cyan-200/70 blur-3xl"></div>

                <div class="relative rounded-3xl border border-white bg-white p-4 shadow-2xl shadow-slate-200/80 sm:p-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Ruang tulisan</p>
                            <p class="mt-1 text-xs text-slate-500">Semua ide, tertata rapi</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Siap digunakan
                        </span>
                    </div>

                    <div class="space-y-3 py-5">
                        <article class="rounded-2xl border border-indigo-100 bg-indigo-50/70 p-5">
                            <div class="flex items-center justify-between">
                                <span class="rounded-md bg-white px-2.5 py-1 text-xs font-medium text-indigo-700">Ide baru</span>
                                <span class="text-xs text-slate-400">01</span>
                            </div>
                            <h2 class="mt-4 text-lg font-semibold text-slate-900">Tulis tanpa kehilangan fokus</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                Catat hal penting, rapikan isinya, dan temukan kembali saat dibutuhkan.
                            </p>
                        </article>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-700" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-900">Cepat ditemukan</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Kelola tulisan dari satu halaman.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-900">Mudah dikelola</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">Buat, ubah, atau hapus kapan saja.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-xl bg-slate-950 px-4 py-3 text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-medium">Mulai dari satu ide</p>
                            <p class="mt-0.5 text-xs text-slate-300">Lanjutkan kapan pun Anda siap.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="border-t border-slate-200/80">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-6 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
                <span class="font-semibold text-slate-700">PostSpace</span>
                <span>Tempat sederhana untuk mengelola ide dan tulisan.</span>
            </div>
        </footer>
    </main>
</template>
