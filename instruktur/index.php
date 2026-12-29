<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

requireRole(['admin', 'instruktur']);

$pdo = getPDO();
$role = currentUserRole();
$refId = currentUserRefId();

$sql = "SELECT
    siswa.nama_siswa,
    kursus.nama_kursus
FROM siswa
LEFT JOIN kursus ON siswa.id_kursus = kursus.id_kursus";

$params = [];
if ($role === 'instruktur' && $refId !== null && $refId !== '') {
    $sql .= " WHERE kursus.id_instruktur = :ref_id";
    $params['ref_id'] = $refId;
}
$sql .= " ORDER BY siswa.nama_siswa ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();
?>

<h2>Daftar Siswa &amp; Kursus yang Diambil</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Kursus yang Diambil</th>
    </tr>
    <?php if (empty($data)): ?>
        <tr>
            <td colspan="3" align="center">Belum ada data siswa.</td>
        </tr>
    <?php else: ?>
        <?php $no = 1; foreach ($data as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e((string) $row['nama_siswa']) ?></td>
                <td><?= e((string) ($row['nama_kursus'] ?? '-')) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<p><a href="../dashboard.php">Kembali ke Dashboard</a></p>
