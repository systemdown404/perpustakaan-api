<?php
ini_set('display_errors', '0');
header("Content-Type: application/json; charset=UTF-8");

function kirim($status, $data) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

set_exception_handler(fn($e) => kirim(500, ['error' => 'Kesalahan server']));

$pdo = new PDO("mysql:host=localhost;dbname=perpustakaan_db;charset=utf8mb4", 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) $body = [];

function query($sql, $isi = []) {
    global $pdo;
    $st = $pdo->prepare($sql);
    $st->execute($isi);
    return $st;
}
