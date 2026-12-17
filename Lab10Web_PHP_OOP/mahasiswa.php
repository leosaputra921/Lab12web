<?php
class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru) {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData() {
        echo "<div class='item'>";
        echo "<b>NIM:</b> " . htmlspecialchars($this->nim) . "<br>";
        echo "<b>Nama:</b> " . htmlspecialchars($this->nama) . "<br>";
        echo "<b>Program Studi:</b> " . htmlspecialchars($this->programStudi);
        echo "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Class Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main class="container"><h1>Latihan 1 - Class dan Object Mahasiswa</h1>
<?php
$mhs1 = new Mahasiswa("312510404", "Leo Saputra", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510405", "Andi", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510406", "Siti", "Manajemen Informatika");
$mhs1->tampilkanData(); $mhs2->tampilkanData(); $mhs3->tampilkanData();
echo "<h2>Setelah program studi mahasiswa pertama diubah</h2>";
$mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak");
$mhs1->tampilkanData();
?>
<p><a href="index.php">Kembali ke aplikasi</a></p></main></body></html>
