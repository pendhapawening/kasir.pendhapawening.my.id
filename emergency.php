<?php
// Script darurat untuk menghapus cache konfigurasi Laravel di cPanel
// Akses file ini via browser: domain-anda.com/emergency.php

$files = glob(__DIR__ . '/../bootstrap/cache/*.php');
$deleted = [];

foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
        $deleted[] = basename($file);
    }
}

echo "<h1>Cache Berhasil Dihapus!</h1>";
echo "File yang dihapus: <br>" . implode('<br>', $deleted);
echo "<br><br>Silakan refresh halaman utama website Anda.";