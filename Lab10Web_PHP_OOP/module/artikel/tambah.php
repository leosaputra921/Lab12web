<?php
$pesan = "";
$judul = trim($_POST["judul"] ?? "");
$kategori = trim($_POST["kategori"] ?? "");
$status = trim($_POST["status"] ?? "Draft");
$tag = trim($_POST["tag"] ?? "");
$isi = trim($_POST["isi"] ?? "");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $kategori === "" || $isi === "") $pesan = "Judul, kategori, dan isi wajib diisi.";
    else {
        try { $db = new Database(); $db->insertArticle($judul, $kategori, $status, $tag, $isi); $_SESSION["flash"] = "Artikel berhasil ditambahkan."; header("Location: " . BASE_URL . "/artikel/index"); exit; }
        catch (Throwable $e) { $pesan = $e->getMessage(); }
    }
}
$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "select", ["Teknologi"=>"Teknologi", "Pendidikan"=>"Pendidikan", "Umum"=>"Umum"], true, $kategori ?: "Teknologi");
$form->addField("status", "Status", "radio", ["Draft"=>"Draft", "Terbit"=>"Terbit"], true, $status);
$form->addField("tag", "Tag (pisahkan dengan koma)", "text", [], false, $tag);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $isi);
?>
<section class="panel"><h2>Tambah Artikel</h2><?php if ($pesan): ?><div class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?><?php $form->displayForm($_POST); ?><p><a href="<?= BASE_URL ?>/artikel/index">Kembali ke daftar</a></p></section>
