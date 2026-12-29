<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireRole(['siswa']);
$idSiswa = currentUserRefId();


$pdo = getPDO();
$stmt = $pdo->prepare(
    "SELECT
        siswa.id_siswa,
        siswa.nama_siswa,
        siswa.alamat,
        siswa.no_hp,
        kursus.nama_kursus
    FROM siswa
    LEFT JOIN kursus ON siswa.id_kursus = kursus.id_kursus
    WHERE siswa.id_siswa = :id_siswa
    LIMIT 1"
);
$stmt->execute(['id_siswa' => $idSiswa]);
$siswa = $stmt->fetch();
?>

<h2>Data Saya</h2>

<?php if (!$siswa): ?>
    <p>Data siswa tidak ditemukan atau akun belum terhubung ke data siswa.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID Siswa</th>
            <th>Nama Siswa</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Kursus yang Diambil</th>
        </tr>
        <tr>
            <td><?= e((string) $siswa['id_siswa']) ?></td>
            <td><?= e((string) $siswa['nama_siswa']) ?></td>
            <td><?= e((string) $siswa['alamat']) ?></td>
            <td><?= e((string) $siswa['no_hp']) ?></td>
            <td><?= e((string) ($siswa['nama_kursus'] ?? '-')) ?></td>
        </tr>
    </table>
<?php endif; ?>

<p><a href="../dashboard.php">Kembali ke Dashboard</a></p>