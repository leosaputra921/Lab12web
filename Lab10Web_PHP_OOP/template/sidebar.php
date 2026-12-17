<aside class="sidebar">
    <h3>Menu Praktikum</h3>
    <?php if (Auth::check()): ?>
        <a href="<?= BASE_URL ?>/dashboard/index">Dashboard</a>
        <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a>
        <a href="<?= BASE_URL ?>/auth/logout">Logout</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= BASE_URL ?>/auth/login">Login</a>
        <a href="<?= BASE_URL ?>/auth/register">Registrasi</a>
    <?php endif; ?>
    <hr>
    <a href="<?= BASE_URL ?>/mobil.php">Class Mobil</a>
    <a href="<?= BASE_URL ?>/mahasiswa.php">Class Mahasiswa</a>
    <a href="<?= BASE_URL ?>/form_input.php">Form Dinamis</a>
    <a href="<?= BASE_URL ?>/database_test.php">Tes Database</a>
    <a href="<?= BASE_URL ?>/tambah_user.php">Form + Database User</a>
</aside>
