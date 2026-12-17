<?php
require_once __DIR__ . '/class/Form.php';
$form = new Form("simpan.php", "Simpan Data Mahasiswa");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "email", [], true);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L"=>"Laki-laki", "P"=>"Perempuan"], true);
$form->addField("agama", "Agama", "select", ["Islam"=>"Islam", "Kristen"=>"Kristen", "Katolik"=>"Katolik", "Hindu"=>"Hindu", "Budha"=>"Budha"], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", ["Membaca"=>"Membaca", "Coding"=>"Coding", "Olahraga"=>"Olahraga", "Traveling"=>"Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Tulis alamat lengkap di sini...");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Form Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container"><h1>Form Input Mahasiswa</h1><p>Contoh penggunaan class Form untuk membuat beberapa jenis input.</p><?php $form->displayForm(); ?><p><a href="index.php">Kembali</a></p></main></body></html>
