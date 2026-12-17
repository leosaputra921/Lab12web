<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$pesan = "";
if (!$id) { echo '<section class="panel"><h2>ID artikel tidak valid.</h2></section>'; return; }
try { $db = new Database(); $article = $db->getArticle($id); }
catch (Throwable $e) { $article = null; $pesan = $e->getMessage(); }
if (!$article) { echo '<section class="panel"><h2>Artikel tidak ditemukan.</h2><a href="' . BASE_URL . '/artikel/index">Kembali</a></section>'; return; }
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? ""); $kategori = trim($_POST["kategori"] ?? "");
    $status = trim($_POST["status"] ?? "Draft"); $tag = trim($_POST["tag"] ?? ""); $isi = trim($_POST["isi"] ?? "");
    if ($judul === "" || $kategori === "" || $isi === "") $pesan = "Judul, kategori, dan isi wajib diisi.";
    else {
        try { $db->updateArticle($id, $judul, $kategori, $status, $tag, $isi); $_SESSION["flash"] = "Artikel berhasil diperbarui."; header("Location: " . BASE_URL . "/artikel/index"); exit; }
        catch (Throwable $e) { $pesan = $e->getMessage(); }
    }
    $article = array_merge($article, $_POST);
}
$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul Artikel", "text", [], true, $article["judul"]);
$form->addField("kategori", "Kategori", "select", ["Teknologi"=>"Teknologi", "Pendidikan"=>"Pendidikan", "Umum"=>"Umum"], true, $article["kategori"]);
$form->addField("status", "Status", "radio", ["Draft"=>"Draft", "Terbit"=>"Terbit"], true, $article["status"]);
$form->addField("tag", "Tag", "text", [], false, $article["tag"]);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $article["isi"]);
?>
<section class="panel"><h2>Ubah Artikel</h2><?php if ($pesan): ?><div class="alert error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?><?php $form->displayForm($article); ?><p><a href="<?= BASE_URL ?>/artikel/index">Kembali ke daftar</a></p></section>
