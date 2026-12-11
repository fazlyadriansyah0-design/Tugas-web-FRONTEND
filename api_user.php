<?php
declare(strict_types=1);
require __DIR__ . '/api_common.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    kirimJson(['status' => false, 'pesan' => 'Sesi tidak ditemukan, silakan login ulang.'], 401);
}
$id = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $conn->prepare('SELECT id, username FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user) {
            kirimJson(['status' => false, 'pesan' => 'User tidak ditemukan.'], 404);
        }
        kirimJson(['status' => true, 'user' => $user]);
    } catch (Throwable $e) {
        error_log('Ambil profil gagal: ' . $e->getMessage());
        kirimJson(['status' => false, 'pesan' => 'Gagal mengambil profil.'], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = ambilInputJson();
    $username = trim((string)($input['username'] ?? ''));
    $password = (string)($input['password'] ?? '');

    if ($username === '' || mb_strlen($username) > 50) {
        kirimJson(['status' => false, 'pesan' => 'Username wajib diisi dan maksimal 50 karakter.'], 422);
    }
    if ($password !== '' && strlen($password) < 6) {
        kirimJson(['status' => false, 'pesan' => 'Password baru minimal 6 karakter.'], 422);
    }

    try {
        $cek = $conn->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
        $cek->bind_param('si', $username, $id);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            kirimJson(['status' => false, 'pesan' => 'Username sudah digunakan akun lain.'], 409);
        }

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET username = ?, password = ? WHERE id = ?');
            $stmt->bind_param('ssi', $username, $hash, $id);
        } else {
            $stmt = $conn->prepare('UPDATE users SET username = ? WHERE id = ?');
            $stmt->bind_param('si', $username, $id);
        }
        $stmt->execute();
        kirimJson(['status' => true, 'pesan' => 'Data berhasil diubah.']);
    } catch (Throwable $e) {
        error_log('Ubah profil gagal: ' . $e->getMessage());
        kirimJson(['status' => false, 'pesan' => 'Gagal mengubah data.'], 500);
    }
}

kirimJson(['status' => false, 'pesan' => 'Metode request tidak diizinkan.'], 405);
