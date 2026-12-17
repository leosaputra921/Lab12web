<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if (!is_string($email) || !is_string($password)) {
        $pesan = "Email atau password tidak sesuai.";
    } else {
        try {
            $db = new Database();
            $user = $db->findUserByEmail(trim($email));

            if ($user && is_string($user["password_hash"]) && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user"] = [
                    "id" => (int) $user["id"],
                    "nama" => $user["nama"],
                    "email" => $user["email"],
                    "role" => $user["role"]
                ];
                header("Location: " . BASE_URL . "/dashboard/index");
                exit;
            }
            $pesan = "Email atau password tidak sesuai.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat login.";
        }
    }
}
?>
<section class="panel">
    <h2>Login</h2>
    <?php if ($pesan !== ""): ?><p class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php endif; ?>
    <form method="post">
        <div class="form-grid">
            <div class="form-field"><label for="email">Email</label><input id="email" type="email" name="email" required></div>
            <div class="form-field"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
        </div>
        <button type="submit">Login</button>
    </form>
    <p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
</section>
