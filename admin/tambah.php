<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(['admin']);

$pdo = getPDO();
$error = '';

function generateIdSiswa(PDO $pdo): string
{
    $stmt = $pdo->query("SELECT id_siswa FROM siswa ORDER BY id_siswa DESC LIMIT 1");
    $lastId = $stmt->fetchColumn();
    if (!$lastId) {
        return 'NS001';
    }
    $nomor = (int) substr((string) $lastId, 2);
    return 'NS' . str_pad((string) ($nomor + 1), 3, '0', STR_PAD_LEFT);
}

$daftarKursus = $pdo->query(
    "SELECT id_kursus, nama_kursus FROM kursus ORDER BY nama_kursus ASC"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Akses ditolak. CSRF token tidak valid.');
    }

    $namaSiswa = trim((string) ($_POST['nama_siswa'] ?? ''));
    $alamat    = trim((string) ($_POST['alamat'] ?? ''));
    $noHp      = trim((string) ($_POST['no_hp'] ?? ''));
    $idKursus  = trim((string) ($_POST['id_kursus'] ?? ''));

    if ($namaSiswa === '' || $alamat === '' || $noHp === '' || $idKursus === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        try {
            $idSiswa = generateIdSiswa($pdo);
            $stmt = $pdo->prepare(
                "INSERT INTO siswa (id_siswa, nama_siswa, alamat, no_hp, id_kursus)
                 VALUES (:id_siswa, :nama_siswa, :alamat, :no_hp, :id_kursus)"
            );
            $stmt->execute([
                'id_siswa'   => $idSiswa,
                'nama_siswa' => $namaSiswa,
                'alamat'     => $alamat,
                'no_hp'      => $noHp,
                'id_kursus'  => $idKursus,
            ]);
            redirect('index.php?pesan=sukses');
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan data siswa. Periksa kembali data yang dimasukkan.';
        }
    }
}
?>
<h2>Tambah Siswa</h2>

<?php if ($error !== ''): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <p>
        <label>ID Siswa Berikutnya</label>
        <strong><?= e(generateIdSiswa($pdo)) ?></strong>
    </p>
    <p>
        <label>Nama Siswa</label><br>
        <input type="text" name="nama_siswa" maxlength="50" required
               value="<?= e((string) ($_POST['nama_siswa'] ?? '')) ?>">
    </p>
    <p>
        <label>Alamat</label><br>
        <input type="text" name="alamat" maxlength="40" required
               value="<?= e((string) ($_POST['alamat'] ?? '')) ?>">
    </p>
    <p>
        <label>No. HP</label><br>
        <input type="text" name="no_hp" maxlength="14" required
               value="<?= e((string) ($_POST['no_hp'] ?? '')) ?>">
    </p>
    <p>
        <label>Kursus yang Diambil</label><br>
        <select name="id_kursus" required>
            <option value="">---Pilih Kursus---</option>
            <?php foreach ($daftarKursus as $k): ?>
                <option
                    value="<?= e((string) $k['id_kursus']) ?>"
                    <?= (string) ($_POST['id_kursus'] ?? '') === (string) $k['id_kursus'] ? 'selected' : '' ?>>
                    <?= e((string) $k['id_kursus']) ?> - <?= e((string) $k['nama_kursus']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <br>
    <button type="submit">Simpan Siswa</button>
    <a href="index.php">Batal</a>
</form>
