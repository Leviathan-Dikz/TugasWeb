<?php

declare(strict_types=1);
require_once __DIR__ . "/config/app.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . '/includes/functions.php';
requireRole(['admin', 'instruktur', 'siswa']);
$role = currentUserRole();
?>
<nav>
    <?php if (in_array($role, ['admin', 'instruktur'], true)): ?>
        <a href="/keamanan_kursus/pendaftaran/index.php" >Data Pendaftaran</a>
            <a href="/keamanan_kursus/security/save_note.php">Catatan Rahasia</a>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
            <a href="/keamanan_kursus/pendaftaran/tambah.php">Tambah Pendaftaran</a>
            <a href="/keamanan_kursus/security/encryption_demo.php">Demo Enkripsi</a>
        <?php endif; ?>
        <?php if ($role === 'siswa'): ?>
            <a href="/keamanan_kursus/siswa/index.php">Halaman Siswa</a>
        <?php endif; ?>
        <a href="/keamanan_kursus/auth/logout.php">Logout</a>
</nav>

<h2>Dashboard</h2>

<p>
    Selamat datang <?= htmlspecialchars(
                        $_SESSION['name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
<ul>
    <li>
        <a href="pendaftaran/index.php">Data Pendaftaran</a>
    </li>
</ul>
<ul>
    <li>
        <a href="security/save_note.php">Simpan Catatan Rahasia</a>
    </li>
</ul>
<ul>
    <li>
        <a href="auth/logout.php">Keluar</a>
    </li>
</ul>
</p>