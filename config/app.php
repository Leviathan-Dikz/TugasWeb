<?php

declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
startSecureSession();
// Setel kunci enkripsi 64 karakter hex (jangan bagikan atau upload ke GitHub, bisa
putenv('APP_ENCRYPTION_KEY=dadcf16eb5da0726fdd8bac1112455d90e560423f1fdcc93cb3002ba171cfb03');

//membuka akses dari file luar untuk mengakses semua fungsi yang ada di difile