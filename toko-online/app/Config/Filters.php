<?php

namespace Config;

/*
 * Filters PasakRimba, cocok untuk CodeIgniter 4.4 dan 4.5 ke atas.
 * Bagian yang ditambahkan aplikasi hanya dua: alias 'auth' dan CSRF global.
 */

if (class_exists(\CodeIgniter\Config\Filters::class)) {
    // CodeIgniter 4.5+: semua alias bawaan (forcehttps, pagecache, dll.) tetap dipakai.
    class Filters extends \CodeIgniter\Config\Filters
    {
        public function __construct()
        {
            parent::__construct();

            $this->aliases['auth'] = \App\Filters\AuthFilter::class;

            if (! in_array('csrf', $this->globals['before'] ?? [], true)) {
                $this->globals['before'][] = 'csrf';
            }
        }
    }
} else {
    // CodeIgniter 4.4 ke bawah
    class Filters extends \CodeIgniter\Config\BaseConfig
    {
        public array $aliases = [
            'csrf'          => \CodeIgniter\Filters\CSRF::class,
            'toolbar'       => \CodeIgniter\Filters\DebugToolbar::class,
            'honeypot'      => \CodeIgniter\Filters\Honeypot::class,
            'invalidchars'  => \CodeIgniter\Filters\InvalidChars::class,
            'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,
            'auth'          => \App\Filters\AuthFilter::class,
        ];

        public array $globals = [
            'before' => ['csrf'],
            'after'  => ['toolbar'],
        ];

        public array $methods = [];

        public array $filters = [];
    }
}
