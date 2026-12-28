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
$id = trim((string) ($_POST['id_pendaftaran'] ?? ''));
if ($id === '' || preg_match('/^P\d{4}$/', $id) !== 1) {
    http_response_code(400);
    exit('ID pendaftaran tidak valid.');
}
$pdo = getPDO();
$stmt = $pdo->prepare('DELETE FROM pendaftaran WHERE id_pendaftaran
= :id');
$stmt->execute(['id' => $id]);
redirect('../pendaftaran/index.php?pesan=hapus');
