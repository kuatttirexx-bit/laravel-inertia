<?php

// Mengembalikan pengaturan konfigurasi mail.
return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send all email
    | messages unless another mailer is explicitly specified when sending
    | the message. All additional mailers can be configured within the
    | "mailers" array. Examples of each type of mailer are provided.
    |
    */

    // Menentukan layanan atau koneksi default.
    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers that can be used
    | when delivering an email. You may specify which one you're using for
    | your mailers below. You may also add additional mailers if needed.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
    */

    // Menentukan daftar mailer.
    'mailers' => [

        // Mendefinisikan grup konfigurasi smtp.
        'smtp' => [
            // Menentukan jenis transport email.
            'transport' => 'smtp',
            // Menentukan skema koneksi.
            'scheme' => env('MAIL_SCHEME'),
            // Menentukan URL dasar aplikasi.
            'url' => env('MAIL_URL'),
            // Menentukan alamat host.
            'host' => env('MAIL_HOST', '127.0.0.1'),
            // Menentukan nomor port.
            'port' => env('MAIL_PORT', 2525),
            // Menentukan nama pengguna.
            'username' => env('MAIL_USERNAME'),
            // Menentukan kata sandi.
            'password' => env('MAIL_PASSWORD'),
            // Menentukan batas waktu koneksi.
            'timeout' => null,
            // Menentukan domain EHLO.
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        // Mendefinisikan grup konfigurasi ses.
        'ses' => [
            // Menentukan jenis transport email.
            'transport' => 'ses',
        ],

        // Mendefinisikan grup konfigurasi postmark.
        'postmark' => [
            // Menentukan jenis transport email.
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
        ],

        // Mendefinisikan grup konfigurasi resend.
        'resend' => [
            // Menentukan jenis transport email.
            'transport' => 'resend',
        ],

        // Mendefinisikan grup konfigurasi sendmail.
        'sendmail' => [
            // Menentukan jenis transport email.
            'transport' => 'sendmail',
            // Menentukan lokai berkas log.
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        // Mendefinisikan grup konfigurasi log.
        'log' => [
            // Menentukan jenis transport email.
            'transport' => 'log',
            // Menentukan channel log.
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        // Mendefinisikan grup konfigurasi array.
        'array' => [
            // Menentukan jenis transport email.
            'transport' => 'array',
        ],

        // Mendefinisikan grup konfigurasi failover.
        'failover' => [
            // Menentukan jenis transport email.
            'transport' => 'failover',
            // Menentukan daftar mailer.
            'mailers' => [
                'smtp',
                'log',
            ],
        ],

        // Mendefinisikan grup konfigurasi roundrobin.
        'roundrobin' => [
            // Menentukan jenis transport email.
            'transport' => 'roundrobin',
            // Menentukan daftar mailer.
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all emails sent by your application to be sent from
    | the same address. Here you may specify a name and address that is
    | used globally for all emails that are sent by your application.
    |
    */

    // Menentukan alamat pengirim global.
    'from' => [
        // Menentukan alamat pengirim.
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        // Menentukan nama aplikasi.
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
