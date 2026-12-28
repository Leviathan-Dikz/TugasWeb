<?php
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin', 'instruktur']);
$idSiswa = currentUserRefId();
$pdo = getPDO();
$sql = "SELECT
pendaftaran.id_pendaftaran,
siswa.nama_siswa,
kursus.nama_kursus,
kursus.biaya,
instruktur.nama_instruktur
FROM pendaftaran
INNER JOIN siswa ON pendaftaran.id_siswa = siswa.id_siswa
INNER JOIN kursus ON pendaftaran.id_kursus = kursus.id_kursus
INNER JOIN instruktur ON kursus.id_instruktur = instruktur.id_instruktur
ORDER BY pendaftaran.id_pendaftaran ASC";
$stmt = $pdo->query($sql);
$data = $stmt->fetchAll();

?>
<h2>Data Pendaftaran Kursus</h2>
<?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'sukses'): ?>
    <p style="color: green;">Data Pendaftaran baru berhasil ditambahkan</p>
<?php endif; ?>
<?php if (currentUserRole() === 'admin'): ?>
    <a href="tambah.php">Tambah</a>
<?php endif; ?>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>

        <th>Siswa</th>
        <th>Kursus</th>
        <th>Instruktur</th>
        <th>Biaya</th>
    </tr>
    <?php if (empty($data)): ?>
        <tr>
            <td colspan="5" align="center">Belum ada pendaftaran</td>
        </tr>
    <?php else: ?>
        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= e((string) $row['id_pendaftaran']) ?></td>
                <td><?= e((string) $row['nama_siswa']) ?></td>
                <td><?= e((string) $row['nama_kursus']) ?></td>
                <td><?= e((string) $row['nama_instruktur']) ?></td>
                <td>Rp <?= number_format((float) $row['biaya_kursus'], 0, ',', '.') ?></td>
            </tr>
        <?php endforeach ?>
    <?php endif ?>
</table>
<p><a href="../dashboard.php">Kembali ke Dashboard</a></p>