<?php

/**
 * Router untuk PHP built-in server.
 *
 * Dipakai oleh `composer run serve` / `composer run dev` agar batas unggah
 * PHP (upload_max_filesize/post_max_size) bisa diberikan lewat flag -d.
 * `php artisan serve` men-spawn proses `php -S` baru tanpa meneruskan -d,
 * sehingga batas upload kembali ke php.ini (default 2M/8M).
 */
$publicPath = __DIR__.'/public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Biarkan server menyajikan file statis (aset build, favicon, dll).
if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

require_once $publicPath.'/index.php';
