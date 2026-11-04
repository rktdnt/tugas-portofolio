<?php
// Entry point utama Vercel Serverless Function
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rtrim($uri, '/');

if ($path === '/proyek' || $path === '/proyek.php') {
    require __DIR__ . '/../proyek.php';
} elseif ($path === '/kontak' || $path === '/kontak.php') {
    require __DIR__ . '/../kontak.php';
} else {
    require __DIR__ . '/../index.php';
}
