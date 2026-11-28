<?php

// Mengembalikan pengaturan konfigurasi filesystems.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    // Mendefinisikan grup konfigurasi disks.
    'disks' => [

        // Mendefinisikan grup konfigurasi local.
        'local' => [
            // Menentukan jenis driver layanan.
            'driver' => 'local',
            // Menentukan direktori penyimpanan.
            'root' => storage_path('app/private'),
            // Menentukan pelayanan berkas langsung.
            'serve' => true,
            // Menentukan pelemparan exception berkas.
            'throw' => false,
            // Menentukan pelaporan error berkas.
            'report' => false,
        ],

        // Mendefinisikan grup konfigurasi public.
        'public' => [
            // Menentukan jenis driver layanan.
            'driver' => 'local',
            // Menentukan direktori penyimpanan.
            'root' => storage_path('app/public'),
            // Menentukan URL dasar aplikasi.
            'url' => env('APP_URL').'/storage',
            // Menentukan visibilitas berkas.
            'visibility' => 'public',
            // Menentukan pelemparan exception berkas.
            'throw' => false,
            // Menentukan pelaporan error berkas.
            'report' => false,
        ],

        // Mendefinisikan grup konfigurasi s3.
        's3' => [
            // Menentukan jenis driver layanan.
            'driver' => 's3',
            // Menentukan kunci enkripsi.
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            // Menentukan wilayah layanan AWS.
            'region' => env('AWS_DEFAULT_REGION'),
            // Menentukan nama bucket penyimpanan.
            'bucket' => env('AWS_BUCKET'),
            // Menentukan URL dasar aplikasi.
            'url' => env('AWS_URL'),
            // Menentukan alamat endpoint layanan.
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            // Menentukan pelemparan exception berkas.
            'throw' => false,
            // Menentukan pelaporan error berkas.
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    // Menentukan tautan simbolik penyimpanan.
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
