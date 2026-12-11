<?php
declare(strict_types=1);
require __DIR__ . '/api_common.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
wajibPost();
$input = ambilInputJson();
$username = trim((string)($input['username'] ?? ''));
$password = (string)($input['password'] ?? '');

if ($username === '' || $password === '') {
    kirimJson(['status' => false, 'pesan' => 'Username dan password wajib diisi.'], 422);
}

try {
    $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $valid = false;
    if ($user) {
        // Terima hash password baru dan password teks lama agar akun lama tetap bisa login.
        $valid = password_verify($password, $user['password']) ||
            hash_equals((string)$user['password'], $password);

        // Jika akun lama masih memakai teks biasa, ubah menjadi hash setelah login sukses.
        if ($valid && !password_get_info($user['password'])['algo']) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
            $update->bind_param('si', $hash, $user['id']);
            $update->execute();
        }
    }

    if (!$valid) {
        kirimJson(['status' => false, 'pesan' => 'Username atau password salah.'], 401);
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    kirimJson(['status' => true, 'pesan' => 'Login berhasil.']);
} catch (Throwable $e) {
    error_log('Login gagal: ' . $e->getMessage());
    kirimJson(['status' => false, 'pesan' => 'Terjadi kesalahan saat login. Periksa log PHP.'], 500);
}
