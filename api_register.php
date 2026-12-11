<?php
declare(strict_types=1);
require __DIR__ . '/api_common.php';

wajibPost();
$input = ambilInputJson();
$username = trim((string)($input['username'] ?? ''));
$password = (string)($input['password'] ?? '');

if ($username === '' || $password === '') {
    kirimJson(['status' => false, 'pesan' => 'Username dan password wajib diisi.'], 422);
}
if (mb_strlen($username) > 50) {
    kirimJson(['status' => false, 'pesan' => 'Username maksimal 50 karakter.'], 422);
}
if (strlen($password) < 6) {
    kirimJson(['status' => false, 'pesan' => 'Password minimal 6 karakter.'], 422);
}

try {
    $cek = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $cek->bind_param('s', $username);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) {
        kirimJson(['status' => false, 'pesan' => 'Username sudah terdaftar.'], 409);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    $insert->bind_param('ss', $username, $hash);
    $insert->execute();

    kirimJson(['status' => true, 'pesan' => 'Registrasi berhasil! Silakan login.']);
} catch (Throwable $e) {
    error_log('Registrasi gagal: ' . $e->getMessage());
    kirimJson(['status' => false, 'pesan' => 'Registrasi gagal. Periksa struktur tabel users atau log PHP.'], 500);
}
