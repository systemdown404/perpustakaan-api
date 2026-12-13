<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST')
    kirim(405, ['error' => 'Method tidak diizinkan']);

$user = query("SELECT * FROM users WHERE username=?", [$body['username'] ?? ''])->fetch();
if (!$user || !password_verify($body['password'] ?? '', $user['password']))
    kirim(401, ['error' => 'Login gagal']);

$token = bin2hex(random_bytes(32));
query("INSERT INTO api_tokens VALUES (?, ?, NOW() + INTERVAL 1 HOUR)", [$token, $user['id']]);
kirim(200, ['token' => $token]);
