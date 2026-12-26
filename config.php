<?php
// Konfigurasi koneksi database lokal
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];

// Konfigurasi error logging aman (Praktikum 13 - Praktik C)
// Ubah APP_DEBUG ke true sementara hanya saat debugging lokal
if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', false);
}

ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
