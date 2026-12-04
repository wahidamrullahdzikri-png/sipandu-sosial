<?php

/**
 * Vercel Serverless Function Entry Point for Laravel
 */

// Siapkan folder storage sementara di /tmp untuk lingkungan Serverless
$storageDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/storage/app/public',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Arahkan eksekusi ke front controller Laravel
require __DIR__ . '/../public/index.php';
