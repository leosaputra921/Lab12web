<?php
class Produk {
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (float)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru) {
        if ($hargaBaru >= 0) $this->harga = (float)$hargaBaru;
    }

    public function tambahStok($jumlah) {
        if ($jumlah > 0) $this->stok += (int)$jumlah;
    }

    public function tampilkanInfo() {
        echo "<div class='item'>";
        echo "<b>Kode:</b> " . htmlspecialchars($this->kode) . "<br>";
        echo "<b>Nama:</b> " . htmlspecialchars($this->nama) . "<br>";
        echo "<b>Harga:</b> Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "<b>Stok:</b> " . $this->stok;
        echo "</div>";
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Class Produk</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container"><h1>Pengayaan - Class Produk</h1>
<?php
$produk = new Produk("P001", "Keyboard", 150000, 10);
echo "<h2>Data awal</h2>"; $produk->tampilkanInfo();
$produk->ubahHarga(175000);
$produk->tambahStok(5);
echo "<h2>Setelah harga dan stok diperbarui</h2>"; $produk->tampilkanInfo();
?>
<p><a href="index.php">Kembali ke aplikasi</a></p></main></body></html>
