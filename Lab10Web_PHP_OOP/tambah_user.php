<?php
require_once __DIR__ . '/class/Database.php';
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } else {
        try {
            $db = new Database();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $pesan = $db->insertUser($nama, $email, $passwordHash) ? "Data berhasil disimpan." : "Data gagal disimpan.";
        } catch (Throwable $e) { $pesan = $e->getMessage(); }
    }
}
$users = [];
try { $db = new Database(); $users = $db->getAllUsers(); } catch (Throwable $e) { if (!$pesan) $pesan = $e->getMessage(); }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Data User</title><link rel="stylesheet" href="assets/style.css"></head><body><main class="container">
<h1>Integrasi Form dan Database - User</h1>
<?php if ($pesan): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
<form method="post"><div class="form-grid"><div class="form-field"><label>Nama lengkap</label><input name="nama" required></div><div class="form-field"><label>Email</label><input type="email" name="email" required></div><div class="form-field"><label>Password</label><input type="password" name="password" minlength="8" required></div></div><button>Simpan Pengguna</button></form>
<h2>Daftar Pengguna</h2><table><tr><th>ID</th><th>Nama</th><th>Email</th></tr><?php foreach ($users as $u): ?><tr><td><?= (int)$u["id"] ?></td><td><?= htmlspecialchars($u["nama"]) ?></td><td><?= htmlspecialchars($u["email"]) ?></td></tr><?php endforeach; ?></table>
<p><a href="index.php">Kembali</a></p></main></body></html>
