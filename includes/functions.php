<?php

declare(strict_types=1);

/**
 * Mengamankan teks sebelum ditampilkan ke halaman HTML.
 *
 * @param string|null $value Teks mentah yang akan ditampilkan ke halaman.
 * @return string Teks hasil escaping. Mengembalikan string kosong jika nilai null.
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * Mengarahkan pengguna ke halaman tujuan.
 *
 * @param string $url Alamat tujuan redirect.
 * @return never Tidak mengembalikan nilai karena proses dihentikan setelah redirect.
 */
function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}

/**
 * Membuat atau mengambil token CSRF dari sesi.
 *
 * @return string Token CSRF yang disimpan di $_SESSION['csrf_token'].
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

/**
 * Memverifikasi token CSRF yang dikirim form dengan token di sesi.
 *
 * @param string $token Token CSRF yang diterima dari input/form.
 * @return bool True jika token valid dan cocok, false jika tidak.
 */
function verifyCsrf(string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Memastikan pengguna sudah login sebelum mengakses halaman tertentu.
 *
 * @return void Tidak mengembalikan nilai. Jika belum login, pengguna diarahkan ke halaman login.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
    }
}
function currentUserRole(): ?string
{
    startSecureSession();
    return $_SESSION['role'] ?? null;
}
function currentUserRefId(): ?string
{
    startSecureSession();
    return isset($_SESSION['ref_id'])
        ? (string) $_SESSION['ref_id']
        : null;
}
/**
 * @param list<string> $allowedRoles
 */
function requireRole(array $allowedRoles): void
{
    startSecureSession();
    if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
        header('Location: /keamanan_kursus/auth/login.php');
        exit;
    }
    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        http_response_code(403);
        exit('403 Forbidden - Anda tidak memiliki akses ke halaman ini.');
    }
}
