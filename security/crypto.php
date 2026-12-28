<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

// Mengambil dan memvalidasi kunci enkripsi
function getEncryptionKey(): string
{
    $key = getenv('APP_ENCRYPTION_KEY');

    if (!is_string($key) || !preg_match('/^[a-f0-9]{64}$/i', $key)) {
        throw new RuntimeException(
            'Kunci enkripsi belum dikonfigurasi'
        );
    }

    return hex2bin($key);
}

// Fungsi enkripsi
function encryptData(string $plainText): string
{
    $key = getEncryptionKey();

    $iv = random_bytes(16);

    $cipherText = openssl_encrypt(
        $plainText,
        'aes-256-cbc',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($cipherText === false) {
        throw new RuntimeException('Enkripsi Gagal');
    }

    $mac = hash_hmac(
        'sha256',
        $iv . $cipherText,
        $key,
        true
    );

    return base64_encode($iv . $mac . $cipherText);
}

// Fungsi dekripsi
function decryptData(string $encryptedData): string
{
    $key = getEncryptionKey();

    $data = base64_decode($encryptedData, true);

    if ($data === false || strlen($data) < 48) {
        throw new RuntimeException('Data tidak Valid');
    }

    $iv = substr($data, 0, 16);
    $mac = substr($data, 16, 32);
    $cipherText = substr($data, 48);

    $expectedMac = hash_hmac(
        'sha256',
        $iv . $cipherText,
        $key,
        true
    );

    if (!hash_equals($expectedMac, $mac)) {
        throw new RuntimeException(
            'Integritas Data tidak valid'
        );
    }

    $plainText = openssl_decrypt(
        $cipherText,
        'aes-256-cbc',
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );

    if ($plainText === false) {
        throw new RuntimeException('Dekripsi Gagal');
    }

    return $plainText;
}