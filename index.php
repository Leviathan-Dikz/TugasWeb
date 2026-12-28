<?php
require_once __DIR__ . '/config/database.php';
try {
    $pdo = getPDO();
    echo "Koneksi database berhasil!";
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
