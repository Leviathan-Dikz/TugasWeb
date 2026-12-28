<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin', 'instruktur']);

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

<?php if (isset($_GET['pesan'])): ?>
    <?php if ($_GET['pesan'] === 'sukses'): ?>
        <p style="color: green;">Data Pendaftaran baru berhasil

            ditambahkan</p>
    <?php elseif ($_GET['pesan'] === 'update'): ?>
        <p style="color: green;">Data Pendaftaran berhasil diperbarui</p>

    <?php elseif ($_GET['pesan'] === 'hapus'): ?>
        <p style="color: green;">Data Pendaftaran berhasil dihapus</p>
    <?php endif; ?>
<?php endif; ?>
<?php if (currentUserRole() === 'admin'): ?>
    <p>
        <a href="tambah.php">Tambah Pendaftaran</a>
    </p>
<?php endif; ?>


<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>

        <th>Siswa</th>
        <th>Kursus</th>
        <th>Instruktur</th>
        <th>Biaya</th>

        <?php if (currentUserRole() === 'admin'): ?>
            <th>Aksi</th>
    </tr>
<?php endif; ?>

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
            <td>Rp <?= number_format((float) $row['biaya'], 0, ',', '.') ?></td>
            <?php if (currentUserRole() === 'admin'): ?>
                <td>
                    <button><a href="edit.php?id=<?= urlencode((string)
                                                    $row['id_pendaftaran']) ?>">Edit</a></button>

                    <form
                        method="POST"
                        action="hapus.php"
                        style="display: inline;"
                        onsubmit="return confirm('Yakin hapus pendaftaran <?=

                                                                            e((string) $row['id_pendaftaran']) ?>?');">
                        <input type="hidden" name="csrf_token" value="<?=
                                                                        e(csrfToken()) ?>">
                        <input type="hidden" name="id_pendaftaran" value="<?=
                                                                            e((string) $row['id_pendaftaran']) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
        </tr>
    <?php endforeach ?>
<?php endif ?>
</table>
<p><a href="../dashboard.php">Kembali ke Dashboard</a></p>