<?php

declare(strict_types=1);
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
$pdo = getPDO();

/*memanggil fungsi getPDO() di database.php */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //logika untuk menjalankan sanitasi sebelum data dikirim
    /*tambahan keamanan CSRF di formulir */
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrf($token)) {
        http_response_code(403);
        exit('Permintaan ditolak : token CSRF tidak valid.');
    }
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    //membuat variabel untuk menyimpan data dari formulir sebelum dikirim
    // verifyCsrf() diambil dari functions.php
    //trim() untuk menghapus spasi kosong dan karakter tak terlihat (seperti baris
    if ($name === '' || !$email || strlen($password) < 8) {
        //filter antara nama, email dan password sebelum dikirim
        exit('Data tidak valid. Periksa kembali formulir');
    }
    $passwordHash = password_hash($password, PASSWORD_ARGON2ID, [
        'memory_cost' => 65536,
        'time_cost' => 3,
        'threads' => 1
    ]);
    /*sebelum dikirim, password diubah menjadi hash dulu dengan algoritma
ARGON2ID
'memory_cost' => 65536, jumlah RAM yang wajib dipakai server saat memproses
satu kata sandi, yaitu 65.536 KiB (64 MB). Ini membuat penyerang kesulitan
menebak kata sandi secara massal dengan kartu grafis (GPU) karena boros memori.
'time_cost' => 3, menentukan jumlah putaran (iterasi) perhitungan algoritma
sebanyak 3 kali. Semakin besar angkanya, semakin lambat proses hashing sehingga
makin sulit ditebak penyerang.
'threads' => 1, menentukan jumlah jalur pemrosesan paralel CPU yang digunakan
(sebanyak 1 thread).

*/
    $stmt = $pdo->prepare("INSERT INTO app_users (name, email, password_hash, role)
VALUES (:name, :email, :password_hash, :role)");
    //mengakses server dengan PDO lewat jalur database.php
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => $passwordHash,
        'role' => 'siswa'
    ]);
    //mengeksekusi sesuai dengan variabel yang dibuat dan nama kolom di database
    redirect('login.php');
    //diarahkan ke login.php jika registrasi gagal
}
?>
<h2>Registrasi Akun</h2>
<form method="POST">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= e(csrfToken()) ?>">
    <input type="text" name="name"
        placeholder="Nama lengkap" required>
    <input type="email" name="email"
        placeholder="Email" required>
    <input type="password" name="password"
        placeholder="Password minimal 8 karakter" required>
    <button type="submit">Daftar</button>
</form>