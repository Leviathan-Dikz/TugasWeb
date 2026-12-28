# Catatan Dokumentasi Kode (PHPDoc & PSR-12) — Proyek Keamanan Kursus

Dokumen ini merangkum tujuan file utama, fungsi-fungsi PHP yang ada, cara penamaan, gaya indentasi, pemakaian PHPDoc, serta catatan singkat tentang PSR-12 pada proyek ini. Bahasanya disusun sederhana agar mudah dipahami saat mengembangkan atau meninjau kode.

## Tujuan setiap file

- `index.php`: mengecek koneksi ke database dengan memanggil `getPDO()` dan menampilkan pesan keberhasilan atau gagal.
- `config/app.php`: menyiapkan sesi (aturan cookie sesi, `session_start()`), mengatur kunci enkripsi lewat environment variable, lalu memuat `includes/functions.php` agar helper tersedia.
- `config/database.php`: menyimpan konfigurasi koneksi MySQL dan menyediakan fungsi `getPDO()` yang mengembalikan instance `PDO` dengan pengaturan error, fetch mode, dan prepared statement.
- `includes/functions.php`: berisi helper umum seperti escape output HTML, redirect, pembuatan/verifikasi token CSRF, dan pengecekan login.
- `auth/register.php`: menangani registrasi akun (validasi input, cek token CSRF, hashing password dengan Argon2id), lalu menyimpan data ke tabel `app_users` dan mengarahkan ke halaman login.
- `auth/login.php`: menangani proses login, mengambil user berdasarkan email, memverifikasi password, membuat sesi baru saat berhasil, lalu redirect ke dashboard.
- `auth/logout.php`: membersihkan data sesi dan cookie sesi, menghancurkan sesi, lalu mengarahkan pengguna ke halaman login.
- `dashboard.php`: halaman setelah login yang menampilkan sapaan dan tautan navigasi (data pendaftaran, simpan catatan rahasia, logout).
- `pendaftaran/index.php`: menampilkan data pendaftaran kursus dalam tabel (hasil join beberapa tabel) untuk pengguna yang sudah login.
- `security/crypto.php`: mengelola kunci enkripsi dari environment, lalu menyediakan fungsi enkripsi dan dekripsi data (AES-256-CBC dengan HMAC SHA-256 untuk pengecekan integritas).
- `security/save_note.php`: halaman untuk menyimpan catatan rahasia (wajib login), mengenkripsi isi catatan, lalu menyimpannya ke tabel `secure_notes`.
- `cek_key.php`: file utilitas untuk pengecekan/keperluan terkait kunci (sesuai kebutuhan pengujian di lingkungan proyek).

## Fungsi setiap fungsi PHP

### `includes/functions.php`

- `e(?string $value): string`  
  Mengamankan teks sebelum ditampilkan di HTML. Nilai `null` diubah menjadi string kosong, lalu di-escape dengan `htmlspecialchars` (mode ENT_QUOTES, UTF-8).

- `redirect(string $url): never`  
  Mengirim header `Location` ke URL tujuan dan menghentikan eksekusi script dengan `exit`.

- `csrfToken(): string`  
  Menghasilkan token CSRF jika belum ada di sesi, menyimpannya ke `$_SESSION['csrf_token']`, lalu mengembalikan token tersebut.

- `verifyCsrf(string $token): bool`  
  Memeriksa apakah token yang dikirim sama dengan token di sesi menggunakan perbandingan aman (`hash_equals`). Mengembalikan `true` jika cocok.

- `requireLogin(): void`  
  Mengecek keberadaan `$_SESSION['user_id']`. Jika tidak ada, pengguna diarahkan ke halaman login melalui `redirect()`.

### `config/database.php`

- `getPDO(): PDO`  
  Membuat dan mengembalikan koneksi `PDO` ke MySQL (berdasarkan variabel konfigurasi di file). Sudah diatur mode error exception, fetch associative, dan non-emulasi prepared statement.

### `security/crypto.php`

- `getEncryptionKey(): string`  
  Mengambil kunci dari environment variable `APP_ENCRYPTION_KEY`. Kunci harus berupa string heksadesimal sepanjang 64 karakter. Jika tidak valid atau tidak diatur, fungsi melempar `RuntimeException`. Hasil dikembalikan dalam bentuk binary (`hex2bin`).

- `encryptData(string $plainText): string`  
  Mengenkripsi teks dengan AES-256-CBC, menambahkan IV acak, lalu membuat HMAC SHA-256 untuk menjaga integritas. Output dikemas (IV + HMAC + ciphertext) dan dikembalikan dalam bentuk Base64. Bisa melempar `RuntimeException` jika enkripsi gagal.

- `decryptData(string $encryptedData): string`  
  Mendekode Base64, memvalidasi panjang data minimal, memisahkan IV, HMAC, dan ciphertext, lalu memverifikasi HMAC dengan `hash_equals`. Jika valid, data didekripsi dan dikembalikan sebagai string. Bisa melempar `RuntimeException` jika data tidak valid, integritas gagal, atau dekripsi gagal.

## Parameter dan nilai kembalian fungsi

- `e(?string $value): string`  
  Parameter: `$value` (opsional/nullable string) berisi teks yang akan ditampilkan. Kembalian: `string` hasil aman untuk HTML (kosong jika input `null`).

- `redirect(string $url): never`  
  Parameter: `$url` (string) alamat tujuan redirect. Kembalian: tidak ada nilai yang dikembalikan secara normal karena fungsi memanggil `exit` (`never`).

- `csrfToken(): string`  
  Tanpa parameter. Kembalian: `string` token CSRF dari sesi (dibuat jika belum ada).

- `verifyCsrf(string $token): bool`  
  Parameter: `$token` (string) token yang dikirim dari form. Kembalian: `bool`, `true` jika cocok dengan token sesi, `false` jika tidak.

- `requireLogin(): void`  
  Tanpa parameter. Kembalian: `void`. Jika belum login, akan redirect ke halaman login (proses berhenti di sana).

- `getPDO(): PDO`  
  Tanpa parameter. Kembalian: objek `PDO` siap pakai untuk query ke database.

- `getEncryptionKey(): string`  
  Tanpa parameter. Kembalian: `string` berisi kunci enkripsi dalam bentuk binary (hasil konversi dari hex). Melempar `RuntimeException` jika konfigurasi kunci tidak valid/tidak ada.

- `encryptData(string $plainText): string`  
  Parameter: `$plainText` (string) teks asli yang akan disimpan/diamankan. Kembalian: `string` hasil enkripsi dalam Base64 (berisi IV, HMAC, ciphertext). Melempar `RuntimeException` jika proses enkripsi gagal.

- `decryptData(string $encryptedData): string`  
  Parameter: `$encryptedData` (string) data terenkripsi dalam Base64. Kembalian: `string` teks asli hasil dekripsi. Melempar `RuntimeException` jika format data salah, integritas tidak valid, atau dekripsi gagal.

## Penamaan variabel dan fungsi

- Nama fungsi cenderung deskriptif. Ada yang memakai gaya camelCase seperti `getPDO`, `csrfToken`, `verifyCsrf`, `encryptData`, `decryptData`, `requireLogin`. Gaya ini dipakai konsisten di bagian helper dan keamanan.
- Nama variabel campuran, disesuaikan konteks:
  - Di alur aplikasi dan query hasil database sering terlihat snake_case, misalnya `nama_siswa`, `nama_kursus`, `encrypted_note`, `user_id`, `password_hash`.
  - Di beberapa bagian logika memakai camelCase sederhana, misalnya `passwordHash`, `encryptedData`, `plainText`, `cipherText`.
- Secara umum nama dipilih agar maksudnya jelas (contoh: `$pdo`, `$stmt`, `$token`, `$key`), lebih mengutamakan keterbacaan daripada memaksakan satu gaya penulisan tunggal di seluruh file.

## Indentasi empat spasi

Kode PHP di proyek ini umumnya menggunakan indentasi 4 spasi untuk blok `{ ... }`, pernyataan bersarang, dan lanjutan argumen. Pola ini terlihat di sebagian besar file seperti `includes/functions.php`, `config/app.php`, `security/crypto.php`, dan halaman-halaman di folder `auth`, `security`, serta `pendaftaran`.

## Penggunaan komentar PHPDoc

PHPDoc digunakan di atas definisi fungsi untuk memberi ringkasan singkat, daftar parameter (`@param`), dan nilai kembalian (`@return`). Isinya menjelaskan tujuan fungsi, arti parameter, serta dampak atau hasil yang dikembalikan (termasuk tipe khusus seperti `void` dan `never` bila perlu).

Contoh gaya PHPDoc yang dipakai/direkomendasikan:

```php
/**
 * Memverifikasi password pengguna.
 *
 * @param string $password Password yang dimasukkan.
 * @param string $hash Hash password dari database.
 * @return bool True jika password cocok.
 */
function verifyUserPassword(
    string $password,
    string $hash
): bool {
    return password_verify($password, $hash);
}
```

## Standar PSR-12 (4 spasi/Tab)

Secara praktis, proyek ini mengikuti semangat PSR-12: gunakan indentasi 4 spasi (lebih disarankan daripada tab agar seragam), kurung kurawal ditulis sesuai gaya yang sudah ada di file, beri spasi setelah kata kunci seperti `if`, `foreach`, dan sejenisnya, serta gunakan `declare(strict_types=1);` di awal file PHP ketika diperlukan. Jika ada editor yang masih memakai tab, sebaiknya dikonversi ke 4 spasi supaya format kode konsisten di semua file.