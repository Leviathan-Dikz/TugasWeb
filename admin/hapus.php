<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$token = (string) ($_POST['csrf_token'] ?? '');
if (!verifyCsrf($token)) {
    http_response_code(403);
    exit('Token CSRF tidak valid.');
}

$id = trim((string) ($_POST['id_siswa'] ?? ''));
if ($id === '' || preg_match('/^NS\d{3,}$/', $id) !== 1) {
    http_response_code(400);
    exit('ID siswa tidak valid.');
}

$pdo = getPDO();
try {
    $pdo->beginTransaction();

    $stmtPendaftaran = $pdo->prepare('DELETE FROM pendaftaran WHERE id_siswa = :id');
    $stmtPendaftaran->execute(['id' => $id]);

    $stmtSiswa = $pdo->prepare('DELETE FROM siswa WHERE id_siswa = :id');
    $stmtSiswa->execute(['id' => $id]);

    $pdo->commit();
    redirect('index.php?pesan=hapus');
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    redirect('index.php?pesan=gagal_hapus');
}
