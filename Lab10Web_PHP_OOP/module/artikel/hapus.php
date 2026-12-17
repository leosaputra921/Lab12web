<?php
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) {
    try { $db = new Database(); $db->deleteArticle($id); $_SESSION["flash"] = "Artikel berhasil dihapus."; }
    catch (Throwable $e) { $_SESSION["flash"] = "Gagal menghapus artikel: " . $e->getMessage(); }
} else { $_SESSION["flash"] = "ID artikel tidak valid."; }
header("Location: " . BASE_URL . "/artikel/index");
exit;
