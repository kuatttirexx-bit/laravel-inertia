<?php


// Mengimpor Str untuk mendukung konfigurasi.
use Illuminate\Support\Str;

// Mengembalikan pengaturan konfigurasi database.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('DB_CONNECTION', 'sqlite'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    // Mendefinisikan grup konfigurasi connections.
    'connections' => [

        // Mendefinisikan grup konfigurasi sqlite.
        'sqlite' => [
            // Menentukan jenis driver layanan.
            'driver' => 'sqlite',
            // Menentukan URL dasar aplikasi.
            'url' => env('DB_URL'),
            // Menentukan lokasi atau nama database.
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            // Menentukan awalan identitas.
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
        ],

        // Mendefinisikan grup konfigurasi mysql.
        'mysql' => [
            // Menentukan jenis driver layanan.
            'driver' => 'mysql',
            // Menentukan URL dasar aplikasi.
            'url' => env('DB_URL'),
            // Menentukan alamat host.
            'host' => env('DB_HOST', '127.0.0.1'),
            // Menentukan nomor port.
            'port' => env('DB_PORT', '3306'),
            // Menentukan lokasi atau nama database.
            'database' => env('DB_DATABASE', 'laravel'),
            // Menentukan nama pengguna.
            'username' => env('DB_USERNAME', 'root'),
            // Menentukan kata sandi.
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            // Menentukan set karakter.
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            // Menentukan aturan pengurutan.
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            // Menentukan awalan identitas.
            'prefix' => '',
            // Menentukan penggunaan awalan pada indeks.
            'prefix_indexes' => true,
            // Menentukan penggunaan mode ketat.
            'strict' => true,
            // Menentukan mesin tabel.
            'engine' => null,
            // Menentukan opsi koneksi lanjutan.
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        // Mendefinisikan grup konfigurasi mariadb.
        'mariadb' => [
            // Menentukan jenis driver layanan.
            'driver' => 'mariadb',
            // Menentukan URL dasar aplikasi.
            'url' => env('DB_URL'),
            // Menentukan alamat host.
            'host' => env('DB_HOST', '127.0.0.1'),
            // Menentukan nomor port.
            'port' => env('DB_PORT', '3306'),
            // Menentukan lokasi atau nama database.
            'database' => env('DB_DATABASE', 'laravel'),
            // Menentukan nama pengguna.
            'username' => env('DB_USERNAME', 'root'),
            // Menentukan kata sandi.
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            // Menentukan set karakter.
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            // Menentukan aturan pengurutan.
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            // Menentukan awalan identitas.
            'prefix' => '',
            // Menentukan penggunaan awalan pada indeks.
            'prefix_indexes' => true,
            // Menentukan penggunaan mode ketat.
            'strict' => true,
            // Menentukan mesin tabel.
            'engine' => null,
            // Menentukan opsi koneksi lanjutan.
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        // Mendefinisikan grup konfigurasi pgsql.
        'pgsql' => [
            // Menentukan jenis driver layanan.
            'driver' => 'pgsql',
            // Menentukan URL dasar aplikasi.
            'url' => env('DB_URL'),
            // Menentukan alamat host.
            'host' => env('DB_HOST', '127.0.0.1'),
            // Menentukan nomor port.
            'port' => env('DB_PORT', '5432'),
            // Menentukan lokasi atau nama database.
            'database' => env('DB_DATABASE', 'laravel'),
            // Menentukan nama pengguna.
            'username' => env('DB_USERNAME', 'root'),
            // Menentukan kata sandi.
            'password' => env('DB_PASSWORD', ''),
            // Menentukan set karakter.
            'charset' => env('DB_CHARSET', 'utf8'),
            // Menentukan awalan identitas.
            'prefix' => '',
            // Menentukan penggunaan awalan pada indeks.
            'prefix_indexes' => true,
            // Menentukan jalur pencarian PostgreSQL.
            'search_path' => 'public',
            // Menentukan mode SSL PostgreSQL.
            'sslmode' => 'prefer',
        ],

        // Mendefinisikan grup konfigurasi sqlsrv.
        'sqlsrv' => [
            // Menentukan jenis driver layanan.
            'driver' => 'sqlsrv',
            // Menentukan URL dasar aplikasi.
            'url' => env('DB_URL'),
            // Menentukan alamat host.
            'host' => env('DB_HOST', 'localhost'),
            // Menentukan nomor port.
            'port' => env('DB_PORT', '1433'),
            // Menentukan lokasi atau nama database.
            'database' => env('DB_DATABASE', 'laravel'),
            // Menentukan nama pengguna.
            'username' => env('DB_USERNAME', 'root'),
            // Menentukan kata sandi.
            'password' => env('DB_PASSWORD', ''),
            // Menentukan set karakter.
            'charset' => env('DB_CHARSET', 'utf8'),
            // Menentukan awalan identitas.
            'prefix' => '',
            // Menentukan penggunaan awalan pada indeks.
            'prefix_indexes' => true,
            // 'encrypt' => env('DB_ENCRYPT', 'yes'),
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    // Menentukan pengaturan migrasi.
    'migrations' => [
        // Menentukan tabel penyimpanan.
        'table' => 'migrations',
        // Menentukan pembaruan tanggal saat migrasi dipublikasikan.
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    // Menentukan pengaturan Redis.
    'redis' => [

        // Menentukan klien Redis.
        'client' => env('REDIS_CLIENT', 'phpredis'),

        // Menentukan opsi koneksi lanjutan.
        'options' => [
            // Menentukan mode kluster Redis.
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            // Menentukan awalan identitas.
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
            // Menentukan penggunaan koneksi persisten.
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        // Menentukan layanan atau koneksi default.
        'default' => [
            // Menentukan URL dasar aplikasi.
            'url' => env('REDIS_URL'),
            // Menentukan alamat host.
            'host' => env('REDIS_HOST', '127.0.0.1'),
            // Menentukan nama pengguna.
            'username' => env('REDIS_USERNAME'),
            // Menentukan kata sandi.
            'password' => env('REDIS_PASSWORD'),
            // Menentukan nomor port.
            'port' => env('REDIS_PORT', '6379'),
            // Menentukan lokasi atau nama database.
            'database' => env('REDIS_DB', '0'),
        ],

        // Mendefinisikan grup konfigurasi cache.
        'cache' => [
            // Menentukan URL dasar aplikasi.
            'url' => env('REDIS_URL'),
            // Menentukan alamat host.
            'host' => env('REDIS_HOST', '127.0.0.1'),
            // Menentukan nama pengguna.
            'username' => env('REDIS_USERNAME'),
            // Menentukan kata sandi.
            'password' => env('REDIS_PASSWORD'),
            // Menentukan nomor port.
            'port' => env('REDIS_PORT', '6379'),
            // Menentukan lokasi atau nama database.
            'database' => env('REDIS_CACHE_DB', '1'),
        ],

    ],

];
