<?php

// Mengembalikan pengaturan konfigurasi queue.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection Name
    |--------------------------------------------------------------------------
    |
    | Laravel's queue supports a variety of backends via a single, unified
    | API, giving you convenient access to each backend using identical
    | syntax for each. The default queue connection is defined below.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure the connection options for every queue backend
    | used by your application. An example configuration is provided for
    | each backend supported by Laravel. You're also free to add more.
    |
    | Drivers: "sync", "database", "beanstalkd", "sqs", "redis", "null"
    |
    */

    // Mendefinisikan grup konfigurasi connections.
    'connections' => [

        // Mendefinisikan grup konfigurasi sync.
        'sync' => [
            // Menentukan jenis driver layanan.
            'driver' => 'sync',
        ],

        // Menentukan lokasi atau nama database.
        'database' => [
            // Menentukan jenis driver layanan.
            'driver' => 'database',
            // Menentukan koneksi database.
            'connection' => env('DB_QUEUE_CONNECTION'),
            // Menentukan tabel penyimpanan.
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            // Menentukan nama antrean.
            'queue' => env('DB_QUEUE', 'default'),
            // Menentukan waktu tunggu ulang job.
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            // Menentukan eksekusi job setelah commit.
            'after_commit' => false,
        ],

        // Mendefinisikan grup konfigurasi beanstalkd.
        'beanstalkd' => [
            // Menentukan jenis driver layanan.
            'driver' => 'beanstalkd',
            // Menentukan alamat host.
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            // Menentukan nama antrean.
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            // Menentukan waktu tunggu ulang job.
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            // Menentukan batas tunggu antrean.
            'block_for' => 0,
            // Menentukan eksekusi job setelah commit.
            'after_commit' => false,
        ],

        // Mendefinisikan grup konfigurasi sqs.
        'sqs' => [
            // Menentukan jenis driver layanan.
            'driver' => 'sqs',
            // Menentukan kunci enkripsi.
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            // Menentukan awalan identitas.
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            // Menentukan nama antrean.
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            // Menentukan wilayah layanan AWS.
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            // Menentukan eksekusi job setelah commit.
            'after_commit' => false,
        ],

        // Menentukan pengaturan Redis.
        'redis' => [
            // Menentukan jenis driver layanan.
            'driver' => 'redis',
            // Menentukan koneksi database.
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            // Menentukan nama antrean.
            'queue' => env('REDIS_QUEUE', 'default'),
            // Menentukan waktu tunggu ulang job.
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            // Menentukan batas tunggu antrean.
            'block_for' => null,
            // Menentukan eksekusi job setelah commit.
            'after_commit' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Job Batching
    |--------------------------------------------------------------------------
    |
    | The following options configure the database and table that store job
    | batching information. These options can be updated to any database
    | connection and table which has been defined by your application.
    |
    */

    // Menentukan pengaturan job batching.
    'batching' => [
        // Menentukan lokasi atau nama database.
        'database' => env('DB_CONNECTION', 'sqlite'),
        // Menentukan tabel penyimpanan.
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | These options configure the behavior of failed queue job logging so you
    | can control how and where failed jobs are stored. Laravel ships with
    | support for storing failed jobs in a simple file or in a database.
    |
    | Supported drivers: "database-uuids", "dynamodb", "file", "null"
    |
    */

    // Menentukan pengaturan job gagal.
    'failed' => [
        // Menentukan jenis driver layanan.
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        // Menentukan lokasi atau nama database.
        'database' => env('DB_CONNECTION', 'sqlite'),
        // Menentukan tabel penyimpanan.
        'table' => 'failed_jobs',
    ],

];
