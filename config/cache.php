<?php


// Mengimpor Str untuk mendukung konfigurasi.
use Illuminate\Support\Str;

// Mengembalikan pengaturan konfigurasi cache.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache store that will be used by the
    | framework. This connection is utilized if another isn't explicitly
    | specified when running a cache operation inside the application.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the cache "stores" for your application as
    | well as their drivers. You may even define multiple stores for the
    | same cache driver to group types of items stored in your caches.
    |
    | Supported drivers: "array", "database", "file", "memcached",
    |                    "redis", "dynamodb", "octane", "null"
    |
    */

    // Mendefinisikan grup konfigurasi stores.
    'stores' => [

        // Mendefinisikan grup konfigurasi array.
        'array' => [
            // Menentukan jenis driver layanan.
            'driver' => 'array',
            'serialize' => false,
        ],

        // Menentukan lokasi atau nama database.
        'database' => [
            // Menentukan jenis driver layanan.
            'driver' => 'database',
            // Menentukan koneksi database.
            'connection' => env('DB_CACHE_CONNECTION'),
            // Menentukan tabel penyimpanan.
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        // Mendefinisikan grup konfigurasi file.
        'file' => [
            // Menentukan jenis driver layanan.
            'driver' => 'file',
            // Menentukan lokai berkas log.
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        // Mendefinisikan grup konfigurasi memcached.
        'memcached' => [
            // Menentukan jenis driver layanan.
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            // Menentukan kredensial SASL.
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            // Menentukan opsi koneksi lanjutan.
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            // Menentukan daftar server Memcached.
            'servers' => [
                [
                    // Menentukan alamat host.
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    // Menentukan nomor port.
                    'port' => env('MEMCACHED_PORT', 11211),
                    // Menentukan bobot server.
                    'weight' => 100,
                ],
            ],
        ],

        // Menentukan pengaturan Redis.
        'redis' => [
            // Menentukan jenis driver layanan.
            'driver' => 'redis',
            // Menentukan koneksi database.
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        // Mendefinisikan grup konfigurasi dynamodb.
        'dynamodb' => [
            // Menentukan jenis driver layanan.
            'driver' => 'dynamodb',
            // Menentukan kunci enkripsi.
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            // Menentukan wilayah layanan AWS.
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            // Menentukan tabel penyimpanan.
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            // Menentukan alamat endpoint layanan.
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        // Mendefinisikan grup konfigurasi octane.
        'octane' => [
            // Menentukan jenis driver layanan.
            'driver' => 'octane',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | When utilizing the APC, database, memcached, Redis, and DynamoDB cache
    | stores, there might be other applications using the same cache. For
    | that reason, you may prefix every cache key to avoid collisions.
    |
    */

    // Menentukan awalan identitas.
    'prefix' => env('CACHE_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_cache_'),

];
