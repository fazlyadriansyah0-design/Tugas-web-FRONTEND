<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function kirimJson(array $data, int $kode = 200): never
{
    http_response_code($kode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function wajibPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        kirimJson(['status' => false, 'pesan' => 'Metode request tidak diizinkan.'], 405);
    }
}

function ambilInputJson(): array
{
    $isi = file_get_contents('php://input');
    $data = json_decode($isi ?: '', true);

    if (!is_array($data)) {
        kirimJson(['status' => false, 'pesan' => 'Data JSON tidak valid.'], 400);
    }

    return $data;
}

try {
    require __DIR__ . '/koneksi.php';
} catch (Throwable $e) {
    error_log('Kesalahan koneksi database: ' . $e->getMessage());
    kirimJson([
        'status' => false,
        'pesan' => 'Koneksi database gagal. Pastikan MySQL aktif dan database db_tugas serta tabel users sudah dibuat.'
    ], 500);
}
