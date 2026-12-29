<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(['admin']);

$pdo = getPDO();
$id = trim((string) ($_GET['id'] ?? $_POST['id_siswa'] ?? ''));

if ($id === '' || preg_match('/^NS\d{3,}$/', $id) !== 1) {
    http_response_code(400);
    exit('ID siswa tidak valid.');
}

$stmt = $pdo->prepare(
    'SELECT id_siswa, nama_siswa, alamat, no_hp, id_kursus
     FROM siswa
     WHERE id_siswa = :id
     LIMIT 1'
);
$stmt->execute(['id' => $id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    http_response_code(404);
    exit('Data siswa tidak ditemukan.');
}

$daftarKursus = $pdo->query(
    'SELECT id_kursus, nama_kursus FROM kursus ORDER BY nama_kursus ASC'
)->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token     = (string) ($_POST['csrf_token'] ?? '');
    $namaSiswa = trim((string) ($_POST['nama_siswa'] ?? ''));
    $alamat    = trim((string) ($_POST['alamat'] ?? ''));
    $noHp      = trim((string) ($_POST['no_hp'] ?? ''));
    $idKursus  = trim((string) ($_POST['id_kursus'] ?? ''));

    if (!verifyCsrf($token)) {
        $error = 'Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($namaSiswa === '' || $alamat === '' || $noHp === '' || $idKursus === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        try {
            $update = $pdo->prepare(
                'UPDATE siswa
                 SET nama_siswa = :nama_siswa, alamat = :alamat, no_hp = :no_hp, id_kursus = :id_kursus
                 WHERE id_siswa = :id'
            );
            $update->execute([
                'nama_siswa' => $namaSiswa,
                'alamat'     => $alamat,
                'no_hp'      => $noHp,
                'id_kursus'  => $idKursus,
                'id'         => $id,
            ]);
            redirect('index.php?pesan=update');
        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data siswa.';
        }
    }

    $siswa['nama_siswa'] = $namaSiswa;
    $siswa['alamat']     = $alamat;
    $siswa['no_hp']      = $noHp;
    $siswa['id_kursus']  = $idKursus;
}
?>
<h2>Edit Siswa (<?= e($id) ?>)</h2>

<?php if ($error !== ''): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id_siswa" value="<?= e($id) ?>">
    <p>
        <label>Nama Siswa</label><br>
        <input type="text" name="nama_siswa" maxlength="50" required
               value="<?= e((string) $siswa['nama_siswa']) ?>">
    </p>
    <p>
        <label>Alamat</label><br>
        <input type="text" name="alamat" maxlength="40" required
               value="<?= e((string) $siswa['alamat']) ?>">
    </p>
    <p>
        <label>No. HP</label><br>
        <input type="text" name="no_hp" maxlength="14" required
               value="<?= e((string) $siswa['no_hp']) ?>">
    </p>
    <p>
        <label>Kursus yang Diambil</label><br>
        <select name="id_kursus" required>
            <?php foreach ($daftarKursus as $k): ?>
                <option
                    value="<?= e((string) $k['id_kursus']) ?>"
                    <?= (string) $k['id_kursus'] === (string) $siswa['id_kursus'] ? 'selected' : '' ?>>
                    <?= e((string) $k['id_kursus']) ?> - <?= e((string) $k['nama_kursus']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <br>
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Batal</a>
</form>
