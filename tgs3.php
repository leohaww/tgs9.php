<?php
class Buku {
    // Property
    public $judul;
    public $pengarang;

    // Constructor untuk mengisi property
    public function __construct($judul, $pengarang) {
        $this->judul = $judul;
        $this->pengarang = $pengarang;
    }

    // Method infoBuku() untuk menampilkan data buku
    public function infoBuku() {
        echo "Judul: " . $this->judul . "<br>";
        echo "Pengarang: " . $this->pengarang . "<br>";
    }
}

// Contoh penggunaan
$buku1 = new Buku("Belajar PHP", "John Doe");
$buku1->infoBuku();
?>
