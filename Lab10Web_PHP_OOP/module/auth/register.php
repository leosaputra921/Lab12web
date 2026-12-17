<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if (!is_string($nama) || !is_string($email) || !is_string($password) || !is_string($konfirmasi)) {
        $pesan = "Data registrasi tidak valid.";
    } else {
        $nama = trim($nama);
        $email = trim($email);

        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Nama dan email yang valid wajib diisi.";
        } elseif (strlen($password) < 8) {
            $pesan = "Password minimal 8 karakter.";
        } elseif ($password !== $konfirmasi) {
            $pesan = "Konfirmasi password tidak sama.";
        } else {
            try {
                $db = new Database();
                if ($db->findUserByEmail($email)) {
                    $pesan = "Email sudah terdaftar.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $pesan = $db->registerUser($nama, $email, $hash)
                        ? "Registrasi berhasil. Silakan login."
                        : "Registrasi gagal.";
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $pesan = "Terjadi kesalahan pada proses registrasi.";
            }
        }
    }
}
?>
<section class="panel">
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ""): ?><p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post">
        <div class="form-grid">
            <div class="form-field"><label for="nama">Nama</label><input id="nama" type="text" name="nama" required></div>
            <div class="form-field"><label for="email">Email</label><input id="email" type="email" name="email" required></div>
            <div class="form-field"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" required></div>
            <div class="form-field"><label for="konfirmasi">Konfirmasi Password</label><input id="konfirmasi" type="password" name="konfirmasi" minlength="8" required></div>
        </div>
        <button type="submit">Daftar</button>
    </form>
    <p><a href="<?= BASE_URL ?>/auth/login">Sudah punya akun? Login</a></p>
</section>
