<?php


// Mengimpor NullHandler untuk mendukung konfigurasi.
use Monolog\Handler\NullHandler;

// Mengimpor StreamHandler untuk mendukung konfigurasi.
use Monolog\Handler\StreamHandler;

// Mengimpor SyslogUdpHandler untuk mendukung konfigurasi.
use Monolog\Handler\SyslogUdpHandler;

// Mengimpor PsrLogMessageProcessor untuk mendukung konfigurasi.
use Monolog\Processor\PsrLogMessageProcessor;

// Mengembalikan pengaturan konfigurasi logging.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default log channel that is utilized to write
    | messages to your logs. The value provided here should match one of
    | the channels present in the list of "channels" configured below.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('LOG_CHANNEL', 'stack'),

    /*
    |--------------------------------------------------------------------------
    | Deprecations Log Channel
    |--------------------------------------------------------------------------
    |
    | This option controls the log channel that should be used to log warnings
    | regarding deprecated PHP and library features. This allows you to get
    | your application ready for upcoming major versions of dependencies.
    |
    */

    // Mendefinisikan grup konfigurasi deprecations.
    'deprecations' => [
        // Menentukan channel log.
        'channel' => env('LOG_DEPRECATIONS_CHANNEL', 'null'),
        // Menentukan pelacakan deprecation.
        'trace' => env('LOG_DEPRECATIONS_TRACE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the log channels for your application. Laravel
    | utilizes the Monolog PHP logging library, which includes a variety
    | of powerful log handlers and formatters that you're free to use.
    |
    | Available drivers: "single", "daily", "slack", "syslog",
    |                    "errorlog", "monolog", "custom", "stack"
    |
    */

    // Menentukan daftar channel log.
    'channels' => [

        // Mendefinisikan grup konfigurasi stack.
        'stack' => [
            // Menentukan jenis driver layanan.
            'driver' => 'stack',
            // Menentukan daftar channel log.
            'channels' => explode(',', env('LOG_STACK', 'single')),
            // Menentukan penanganan exception.
            'ignore_exceptions' => false,
        ],

        // Mendefinisikan grup konfigurasi single.
        'single' => [
            // Menentukan jenis driver layanan.
            'driver' => 'single',
            // Menentukan lokai berkas log.
            'path' => storage_path('logs/laravel.log'),
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan penggantian placeholder pesan.
            'replace_placeholders' => true,
        ],

        // Mendefinisikan grup konfigurasi daily.
        'daily' => [
            // Menentukan jenis driver layanan.
            'driver' => 'daily',
            // Menentukan lokai berkas log.
            'path' => storage_path('logs/laravel.log'),
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan masa penyimpanan log harian.
            'days' => env('LOG_DAILY_DAYS', 14),
            // Menentukan penggantian placeholder pesan.
            'replace_placeholders' => true,
        ],

        // Mendefinisikan grup konfigurasi slack.
        'slack' => [
            // Menentukan jenis driver layanan.
            'driver' => 'slack',
            // Menentukan URL dasar aplikasi.
            'url' => env('LOG_SLACK_WEBHOOK_URL'),
            // Menentukan nama pengguna.
            'username' => env('LOG_SLACK_USERNAME', 'Laravel Log'),
            'emoji' => env('LOG_SLACK_EMOJI', ':boom:'),
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'critical'),
            // Menentukan penggantian placeholder pesan.
            'replace_placeholders' => true,
        ],

        // Mendefinisikan grup konfigurasi papertrail.
        'papertrail' => [
            // Menentukan jenis driver layanan.
            'driver' => 'monolog',
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan handler Monolog.
            'handler' => env('LOG_PAPERTRAIL_HANDLER', SyslogUdpHandler::class),
            // Menentukan parameter handler.
            'handler_with' => [
                // Menentukan alamat host.
                'host' => env('PAPERTRAIL_URL'),
                // Menentukan nomor port.
                'port' => env('PAPERTRAIL_PORT'),
                'connectionString' => 'tls://'.env('PAPERTRAIL_URL').':'.env('PAPERTRAIL_PORT'),
            ],
            // Menentukan pemroses pesan log.
            'processors' => [PsrLogMessageProcessor::class],
        ],

        // Mendefinisikan grup konfigurasi stderr.
        'stderr' => [
            // Menentukan jenis driver layanan.
            'driver' => 'monolog',
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan handler Monolog.
            'handler' => StreamHandler::class,
            'formatter' => env('LOG_STDERR_FORMATTER'),
            // Mendefinisikan grup konfigurasi with.
            'with' => [
                'stream' => 'php://stderr',
            ],
            // Menentukan pemroses pesan log.
            'processors' => [PsrLogMessageProcessor::class],
        ],

        // Mendefinisikan grup konfigurasi syslog.
        'syslog' => [
            // Menentukan jenis driver layanan.
            'driver' => 'syslog',
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan fasilitas syslog.
            'facility' => env('LOG_SYSLOG_FACILITY', LOG_USER),
            // Menentukan penggantian placeholder pesan.
            'replace_placeholders' => true,
        ],

        // Mendefinisikan grup konfigurasi errorlog.
        'errorlog' => [
            // Menentukan jenis driver layanan.
            'driver' => 'errorlog',
            // Menentukan batas level log.
            'level' => env('LOG_LEVEL', 'debug'),
            // Menentukan penggantian placeholder pesan.
            'replace_placeholders' => true,
        ],

        // Mendefinisikan grup konfigurasi null.
        'null' => [
            // Menentukan jenis driver layanan.
            'driver' => 'monolog',
            // Menentukan handler Monolog.
            'handler' => NullHandler::class,
        ],

        // Mendefinisikan grup konfigurasi emergency.
        'emergency' => [
            // Menentukan lokai berkas log.
            'path' => storage_path('logs/laravel.log'),
        ],

    ],

];
