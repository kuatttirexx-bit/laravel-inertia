<!-- Menyatakan bahwa dokumen menggunakan standar HTML5. -->
<!DOCTYPE html>
<!-- Menjadi elemen akar halaman dan menetapkan bahasa dari lokasi aplikasi. -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <!-- Mengelompokkan metadata, judul, aset, dan konfigurasi awal halaman. -->
    <head>
        <!-- Menentukan pengaturan karakter agar teks ditampilkan dengan benar. -->
        <meta charset="utf-8">
        <!-- Mengatur tampilan agar responsif pada berbagai ukuran layar. -->
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Menampilkan judul aplikasi dari konfigurasi dan sinkron dengan Inertia. -->
        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Menyiapkan aset font yang digunakan pada seluruh tampilan. -->
        <!-- Mempercepat koneksi ke penyedia font yang digunakan aplikasi. -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <!-- Memuat keluarga font Figtree beserta variasi tampilannya. -->
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Memuat semua aset JavaScript yang dibutuhkan halaman. -->
        <!-- Menyediakan rute Laravel bagi JavaScript pada halaman frontend. -->
        @routes
        <!-- Memuat bundel JavaScript dan komponen Vue halaman yang aktif. -->
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        <!-- Memuat elemen head tambahan yang dikelola Inertia. -->
        @inertiaHead
    </head>
    <!-- Menjadi wadah utama konten yang dirender pada halaman. -->
    <body class="font-sans antialiased">
        <!-- Merender komponen halaman Inertia di dalam dokumen. -->
        @inertia
    </body>
</html>
