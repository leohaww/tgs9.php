<?php
class Mahasiswa {
    // Property
    public $nama;

    // Constructor
    public function __construct($nama) {
        $this->nama = $nama;
    }

    // Method
    public function tampilkanNama() {
        echo "Nama Mahasiswa: " . $this->nama . "<br>";
    }
}

// Buat 1 objek Mahasiswa dan tampilkan namanya
$mahasiswa1 = new Mahasiswa("John Doe");
$mahasiswa1->tampilkanNama();
?>
