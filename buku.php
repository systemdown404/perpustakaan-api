<?php
require 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE']))
    kirim(405, ['error' => 'Method tidak diizinkan']);

if ($method == 'GET') {
    if (($_SERVER['HTTP_X_API_KEY'] ?? '') !== 'abc123')
        kirim(401, ['error' => 'API key tidak valid']);
} else {
    $token = str_replace('Bearer ', '', $_SERVER['HTTP_AUTHORIZATION'] ?? '');
    if (!query("SELECT 1 FROM api_tokens WHERE token=? AND expired_at > NOW()", [$token])->fetch())
        kirim(401, ['error' => 'Token tidak valid']);
}

if ($id !== null || $method == 'PUT' || $method == 'DELETE') {
    $buku = query("SELECT * FROM buku WHERE id=?", [(int) $id])->fetch(PDO::FETCH_ASSOC);
    if (!$buku) kirim(404, ['error' => 'Data tidak ditemukan']);
}

if ($method == 'POST' || $method == 'PUT') {
    if (empty($body['judul']) || empty($body['penulis']))
        kirim(400, ['error' => 'judul dan penulis wajib diisi']);
    if (!preg_match('/^\d{4}$/', $body['tahun'] ?? ''))
        kirim(422, ['error' => 'tahun harus 4 digit angka']);
    $isi = [$body['judul'], $body['penulis'], $body['tahun']];
}

if ($method == 'GET') {
    kirim(200, $id !== null ? $buku : query("SELECT * FROM buku")->fetchAll(PDO::FETCH_ASSOC));
}
if ($method == 'POST') {
    query("INSERT INTO buku (judul, penulis, tahun) VALUES (?,?,?)", $isi);
    kirim(201, ['id' => (int) $pdo->lastInsertId(), 'pesan' => 'Data dibuat']);
}
if ($method == 'PUT') {
    query("UPDATE buku SET judul=?, penulis=?, tahun=? WHERE id=?", [...$isi, (int) $id]);
    kirim(200, ['pesan' => 'Data diubah']);
}
query("DELETE FROM buku WHERE id=?", [(int) $id]);
kirim(200, ['pesan' => 'Data dihapus']);
