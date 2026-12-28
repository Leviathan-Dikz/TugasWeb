<?php

declare(strict_types=1);
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../security/crypto.php";
require_once __DIR__ . '/../includes/functions.php';
requireRole(['admin', 'instruktur']);
//memastikan bahwa user masih dalam mode login
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = trim($_POST['note'] ?? '');
    if ($note === '') {
        exit("Catatan tidak boleh kosong");
    }

    $encryptedNote = encryptData($note);
    $stmt = $pdo->prepare("INSERT INTO secure_notes(user_id, encrypted_note)
VALUES (:user_id, :encrypted_note)");
    $stmt->execute([
        'user_id' => $_SESSION['user_id'],
        'encrypted_note' => $encryptedNote
    ]);
    echo "Catatan berhasil disimpan dan dienkripsi";
}
?>

<h2>Simpan Catatan Rahasia</h2>
<form method="post">
    <textarea name="note" placeholder="Masukkan catatan rahasia !"
        required></textarea>
    <button type="submit">Eknripsi dan Simpan</button>
</form>
<a href="../dashboard.php">kembali</a>