<?php

require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/functions.php";

requireRole(['admin']);
$error = '';
$pdo = getPDO();

function generateIdPendaftaran(PDO $pdo): string
{
    $stmt = $pdo->query("SELECT id_pendaftaran FROM pendaftaran ORDER BY
id_pendaftaran DESC LIMIT 1");
    $lastId = $stmt->fetchColumn();
    if (!$lastId) {
        return 'P0001';
    }
    $nomor = (int) substr((string) $lastId, 1);
    return 'P' . str_pad((string) ($nomor + 1), 4, '0', STR_PAD_LEFT);
}

$daftar_siswa = $pdo->query("SELECT id_siswa, nama_siswa FROM siswa
ORDER BY nama_siswa ASC")->fetchAll();
$sql_kursus = "SELECT
kursus.id_kursus,
kursus.nama_kursus,
kursus.biaya_kursus,
instruktur.nama_instruktur
FROM kursus
INNER JOIN instruktur ON kursus.id_instruktur =

instruktur.id_instruktur

ORDER BY kursus.nama_kursus ASC";

$daftar_kursus = $pdo->query($sql_kursus)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        die("Akses ditolak. CSRF token tidak valid");
    }
    $id_siswa = trim((string) ($_POST['id_siswa'] ?? ''));
    $id_kursus = trim((string) ($_POST['id_kursus'] ?? ''));

    if ($id_siswa === '' || $id_kursus === '') {
        $error = "Pilih siswa dan kursus yang valid";
    } else {
        try {
            $id_pendaftaran = generateIdPendaftaran($pdo);
            $stmt = $pdo->prepare("INSERT INTO pendaftaran(id_pendaftaran,

id_siswa, id_kursus)
VALUES(:id_pendaftaran, :id_siswa, :id_kursus)");

            $stmt->execute([
                ':id_pendaftaran' => $id_pendaftaran,
                ':id_siswa' => $id_siswa,
                ':id_kursus' => $id_kursus
            ]);
            header('Location: index.php?pesan=sukses');
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan pendaftaran. Periksa lagi resali data";
        }
    }
}
?>
<h2>Tambah Pendaftaran</h2>
<?php if ($error): ?>
    <p style="color:red;"><?= e($error) ?></p>
<?php endif; ?>
<form action="" method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <p>
        <label>ID Pendaftaran Berikutnya </label>
        <strong><?= e(generateIdPendaftaran($pdo)) ?></strong>
    </p>
    <p>
        <label>Pilih Siswa</label>
        <select name="id_siswa" required>
            <option value="">---Pilih Siswa---</option>
            <?php foreach ($daftar_siswa as $s): ?>
                <option value="<?= e((string) $s['id_siswa']) ?>">
                    <?= e((string) $s['id_siswa']) ?> - <?= e((string) $s['nama_siswa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label>Pilih Kursus</label>
        <select name="id_kursus" required>
            <option value="">---Pilih Kursus---</option>
            <?php foreach ($daftar_kursus as $k): ?>
                <option value="<?= e((string) $k['id_kursus']) ?>">
                    <?= e((string) $k['id_kursus']) ?> - <?= e((string) $k['nama_kursus']) ?>
                    (<?= e((string) $k['nama_instruktur']) ?> - Rp <?=
                                                                    number_format((float) $k['biaya_kursus'], 0, ',', '.') ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <br><br>
    <button type="submit">Simpan Pendaftaran</button>
    <a href="index.php">Batal</a>
</form>s