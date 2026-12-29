<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(['admin']);

$pdo = getPDO();
$sql = "SELECT
    siswa.id_siswa,
    siswa.nama_siswa,
    siswa.alamat,
    siswa.no_hp,
    kursus.nama_kursus,
    instruktur.nama_instruktur
FROM siswa
LEFT JOIN kursus ON siswa.id_kursus = kursus.id_kursus
LEFT JOIN instruktur ON kursus.id_instruktur = instruktur.id_instruktur
ORDER BY siswa.id_siswa ASC";
$data = $pdo->query($sql)->fetchAll();
?>

<h2>Kelola Data Siswa (Admin)</h2>

<?php if (isset($_GET['pesan'])): ?>
    <?php if ($_GET['pesan'] === 'sukses'): ?>
        <p style="color: green;">Data siswa berhasil ditambahkan.</p>
    <?php elseif ($_GET['pesan'] === 'update'): ?>
        <p style="color: green;">Data siswa berhasil diperbarui.</p>
    <?php elseif ($_GET['pesan'] === 'hapus'): ?>
        <p style="color: green;">Data siswa berhasil dihapus.</p>
    <?php elseif ($_GET['pesan'] === 'gagal_hapus'): ?>
        <p style="color: red;">Data siswa tidak bisa dihapus karena masih terhubung dengan data pendaftaran.</p>
    <?php endif; ?>
<?php endif; ?>

<p>
    <a href="tambah.php">Tambah Siswa</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama Siswa</th>
        <th>Alamat</th>
        <th>No. HP</th>
        <th>Kursus</th>
        <th>Instruktur</th>
        <th>Aksi</th>
    </tr>

    <?php if (empty($data)): ?>
        <tr>
            <td colspan="7" align="center">Belum ada data siswa.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= e((string) $row['id_siswa']) ?></td>
                <td><?= e((string) $row['nama_siswa']) ?></td>
                <td><?= e((string) $row['alamat']) ?></td>
                <td><?= e((string) $row['no_hp']) ?></td>
                <td><?= e((string) ($row['nama_kursus'] ?? '-')) ?></td>
                <td><?= e((string) ($row['nama_instruktur'] ?? '-')) ?></td>
                <td>
                    <a href="edit.php?id=<?= urlencode((string) $row['id_siswa']) ?>">Edit</a>
                    <form
                        method="POST"
                        action="hapus.php"
                        style="display: inline;"
                        onsubmit="return confirm('Yakin hapus siswa <?= e((string) $row['id_siswa']) ?>?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id_siswa" value="<?= e((string) $row['id_siswa']) ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<p><a href="../dashboard.php">Kembali ke Dashboard</a></p>
