<?php
try { $db = new Database(); $articles = $db->getAllArticles(); }
catch (Throwable $e) { $articles = []; $dbError = $e->getMessage(); }
?>
<section class="panel"><div class="panel-heading"><div><h2>Daftar Artikel</h2><p>Kelola data artikel melalui operasi CRUD.</p></div><div><a class="button" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a> <button type="button" id="reloadArticles">Muat ulang via API</button></div></div>
<?php if (!empty($dbError)): ?><div class="alert error"><?= htmlspecialchars($dbError, ENT_QUOTES, "UTF-8") ?><br>Pastikan database dan tabel sudah dibuat melalui database.sql.</div><?php endif; ?>
<?php if (!empty($_SESSION["flash"])): ?><div class="alert success"><?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?></div><?php unset($_SESSION["flash"]); endif; ?>
<p id="articleApiMessage" class="alert" role="status" aria-live="polite">Memuat daftar artikel dari API...</p>
<table><thead><tr><th>No.</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr></thead><tbody id="articleList" data-api-url="<?= htmlspecialchars(BASE_URL . "/api/artikel.php", ENT_QUOTES, "UTF-8") ?>" data-base-url="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, "UTF-8") ?>">
<?php if (!$articles): ?><tr><td colspan="6">Belum ada data artikel.</td></tr><?php else: foreach ($articles as $i=>$a): ?><tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($a["judul"]) ?></td><td><?= htmlspecialchars($a["kategori"]) ?></td><td><?= htmlspecialchars($a["status"]) ?></td><td><?= htmlspecialchars($a["tag"]) ?></td><td><a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a> | <a onclick="return confirm('Yakin ingin menghapus artikel ini?')" href="<?= BASE_URL ?>/artikel/hapus?id=<?= (int)$a["id"] ?>">Hapus</a></td></tr><?php endforeach; endif; ?>
</tbody></table></section>
<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
