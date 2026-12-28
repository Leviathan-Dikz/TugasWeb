<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin']);
$pdo = getPDO();
$id = trim((string) ($_GET['id'] ?? $_POST['id_pendaftaran'] ?? ''));
if ($id === '' || preg_match('/^P\d{4}$/', $id) !== 1) {
    http_response_code(400);
    exit('ID pendaftaran tidak valid.');
}
$stmt = $pdo->prepare(
    'SELECT id_pendaftaran, id_siswa, id_kursus
FROM pendaftaran
WHERE id_pendaftaran = :id
LIMIT 1'
);
$stmt->execute(['id' => $id]);
$pendaftaran = $stmt->fetch();
if (!$pendaftaran) {
    http_response_code(404);
    exit('Data pendaftaran tidak ditemukan.');
}
$daftarSiswa = $pdo->query(
    'SELECT id_siswa, nama_siswa FROM siswa ORDER BY nama_siswa ASC'
)->fetchAll();
$daftarKursus = $pdo->query(
    'SELECT id_kursus, nama_kursus FROM kursus ORDER BY nama_kursus
ASC'
)->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $idSiswa = trim((string) ($_POST['id_siswa'] ?? ''));
    $idKursus = trim((string) ($_POST['id_kursus'] ?? ''));
    if (!verifyCsrf($token)) {
        $error = 'Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($idSiswa === '' || $idKursus === '') {
        $error = 'Siswa dan kursus wajib dipilih.';
    } else {
        $update = $pdo->prepare(
            'UPDATE pendaftaran
SET id_siswa = :id_siswa, id_kursus = :id_kursus
WHERE id_pendaftaran = :id'
        );
        $update->execute([
            'id_siswa' => $idSiswa,
            'id_kursus' => $idKursus,
            'id' => $id,
        ]);
        redirect('../pendaftaran/index.php?pesan=update');
    }
    $pendaftaran['id_siswa'] = $idSiswa;
    $pendaftaran['id_kursus'] = $idKursus;
}
?>
<h2>Edit Pendaftaran (<?= e($id) ?>)</h2>
<?php if ($error !== ''): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endif; ?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id_pendaftaran" value="<?= e($id) ?>">
    <label>Siswa:</label><br>
    <select name="id_siswa" required>
        <?php foreach ($daftarSiswa as $siswa): ?>
            <option
                value="<?= e((string) $siswa['id_siswa']) ?>"
                <?= $siswa['id_siswa'] === $pendaftaran['id_siswa'] ? 'selected' : '' ?>>
                <?= e((string) $siswa['id_siswa'] . ' - ' . (string) $siswa['nama_siswa']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <label>Kursus:</label><br>
    <select name="id_kursus" required>
        <?php foreach ($daftarKursus as $kursus): ?>
            <option
                value="<?= e((string) $kursus['id_kursus']) ?>"
                <?= $kursus['id_kursus'] === $pendaftaran['id_kursus'] ? 'selected' : ''
                ?>>
                <?= e((string) $kursus['id_kursus'] . ' - ' . (string)
                $kursus['nama_kursus']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>