<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
$data = [
    "nama" => trim($_POST["nama"] ?? ""),
    "email" => trim($_POST["email"] ?? ""),
    "tanggal_lahir" => trim($_POST["tanggal_lahir"] ?? ""),
    "jenis_kelamin" => trim($_POST["jenis_kelamin"] ?? ""),
    "agama" => trim($_POST["agama"] ?? ""),
    "hobi" => $_POST["hobi"] ?? [],
    "alamat" => trim($_POST["alamat"] ?? "")
];
$error = [];
if ($data["nama"] === "") $error[] = "Nama wajib diisi.";
if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $error[] = "Format email tidak valid.";
if ($data["tanggal_lahir"] === "") $error[] = "Tanggal lahir wajib diisi.";
if ($data["alamat"] === "") $error[] = "Alamat wajib diisi.";
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hasil Form</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container"><h1>Hasil Pengiriman Form</h1>
<?php if ($_SERVER["REQUEST_METHOD"] !== "POST"): ?>
<p>Halaman ini menerima data melalui metode POST. Silakan isi form terlebih dahulu.</p>
<?php elseif ($error): ?><div class="alert error"><b>Periksa kembali:</b><ul><?php foreach ($error as $err) echo "<li>" . e($err) . "</li>"; ?></ul></div>
<?php else: ?><div class="alert success">Data berhasil diterima dan lolos validasi.</div>
<?php foreach (["nama"=>"Nama", "email"=>"Email", "tanggal_lahir"=>"Tanggal lahir", "jenis_kelamin"=>"Jenis kelamin", "agama"=>"Agama", "alamat"=>"Alamat"] as $key=>$label): ?>
<p><b><?= e($label) ?>:</b> <?= e($data[$key]) ?></p>
<?php endforeach; ?>
<p><b>Hobi:</b> <?= e(implode(", ", array_map("strval", is_array($data["hobi"]) ? $data["hobi"] : []))) ?></p>
<?php endif; ?>
<p><a href="form_input.php">Kembali ke form</a></p></main></body></html>
