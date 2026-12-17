<?php
require_once __DIR__ . '/class/Database.php';
$message = "";
try {
    $db = new Database();
    $message = "Koneksi database berhasil.";
} catch (Throwable $e) {
    $message = $e->getMessage();
}
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Uji Database</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="container"><h1>Pengujian Database</h1><p><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p><p><a href="index.php">Kembali</a></p></main></body></html>
